<?php
declare(strict_types=1);

/**
 * Illustrative sample — simplified for the public showcase.
 *
 * The pattern BARGA uses for every currency movement: an idempotency
 * key plus a unique constraint makes double-crediting impossible,
 * even under double-taps, replayed callbacks or concurrent workers.
 * This is not production code.
 */
final class LedgerSample
{
    public function __construct(private PDO $db) {}

    /**
     * Credit a player's balance exactly once per $idempotencyKey.
     * Returns true if this call applied the credit, false if it had
     * already been applied earlier.
     */
    public function creditOnce(
        int $playerId,
        int $amount,
        string $reason,
        string $idempotencyKey,
    ): bool {
        $this->db->beginTransaction();
        try {
            // UNIQUE(idempotency_key) in the schema is the real guard;
            // INSERT IGNORE turns a replay into a no-op we can detect.
            $stmt = $this->db->prepare(
                'INSERT IGNORE INTO ledger
                     (player_id, amount, reason, idempotency_key)
                 VALUES (?, ?, ?, ?)'
            );
            $stmt->execute([$playerId, $amount, $reason, $idempotencyKey]);

            if ($stmt->rowCount() === 0) {
                $this->db->rollBack();
                return false; // already credited — safe to ignore
            }

            $this->db->prepare(
                'UPDATE players SET balance = balance + ? WHERE id = ?'
            )->execute([$amount, $playerId]);

            $this->db->commit();
            return true;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}
