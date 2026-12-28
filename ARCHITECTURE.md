# BARGA — Architecture Overview

A high-level view of how BARGA works. Implementation details and the
production source are private.

## System shape

```
Telegram client
 ├─ Bot (private chat / groups / inline)
 │    ├─ Entry, invites, group tables
 │    ├─ Admin Center (full operations UI)
 │    └─ Notifications, receipt approval
 └─ Mini App (game table)
      └─ Polling client ──► PHP API ──► MariaDB
                              ├─ Game engines (Hokm / Shelem / casual)
                              ├─ Economy ledger (Gold / Gem / VIP)
                              ├─ Queue + scheduler (timers, backups)
                              └─ Ops log outbox ──► Telegram log group (Topics)
```

## Key decisions

### Server-authoritative state
The database holds the single source of truth for every game. Clients
receive only the state they are allowed to see — their own hand, public
table state and scores. Turn timers, auto-actions on absence and
forfeits are enforced by server deadlines, not by trusting the client.

### Polling instead of WebSocket
BARGA runs on ordinary shared hosting, so there is no long-lived
process. The Mini App polls at a short interval; unchanged state returns
a tiny response, and warm polls were profiled down to a handful of SQL
statements. This keeps hosting costs near zero while the table still
feels live.

### Economy as a ledger
Every Gold/Gem movement is an idempotent ledger entry. Payment receipt
approval credits exactly once even if an admin double-taps, a callback
is replayed, or the same receipt image is uploaded twice (detected by
content hash). Rewards are daily-capped and ranking/XP only count
complete public matches, which removes most farming paths.

### Operations inside Telegram
There is no web admin panel to secure or leak. Administration happens in
the bot's private chat, authorized by numeric Telegram ID on every
action, with sensitive operations requiring confirmation and writing an
audit record. Operational events flow through a deduplicated outbox to a
private log group with Topics; backups are scheduled, checksummed and
restore-tested, and are never sent to the log group.

### Cache-proof releases
Telegram WebViews cache aggressively and sometimes ignore query-string
versioning, so public assets ship with the release version in the file
name itself. Each release is a small, reviewed update package over the
previous installed version, keeping configuration and runtime data
untouched.

## Scale notes

Designed for a growing club rather than a mass-market launch: indexed
hot paths, queue fencing for concurrent workers, per-job scheduler
locks and crash recovery. Load characteristics are measured on the live
host before any capacity claims are made.
