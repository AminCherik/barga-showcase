# BARGA Card Club 🃏

**A Telegram Mini App card club for Hokm and Shelem — live with real players.**

> هر دست، یک داستان — *Every hand tells a story.*

🎮 Play: [@BargaGameBot](https://t.me/BargaGameBot)

BARGA is a complete multiplayer card platform that runs entirely inside
Telegram: a bot for entry, groups and administration, and a Mini App for
the game table. It is designed, built and operated by
[Amin Noruzi](https://github.com/AminCherik) — product, game rules,
economy, QA and live operations — through AI-assisted development.

This repository is the public showcase. The production source is private;
what you will find here is the product story, architecture and selected
illustrative samples.

## What players get

- **Hokm** — classic 4-player partnership game, plus a 2-player duel mode
  with the traditional burn-and-draw deal
- **Shelem** — full bidding, widow exchange and 165-point scoring
- **Casual games** — Spades, Hearts, Haft Khabis and Rangchin for quick rounds
- **Public and private rooms**, group tables, inline invites and quick play
- **Progression** — XP, daily missions, achievements, leaderboards,
  separate rankings per mode, referrals
- **Club economy** — Gold and Gem currencies, cosmetic card decks, VIP;
  no betting, no cash-out, no pay-to-win
- **Persian-first UX** — RTL interface, Vazirmatn typography, custom
  pre-rendered card decks

## Engineering highlights

- **Server-authoritative game logic** — hands, turns and scoring are
  decided on the server; clients only render state. Players never see
  each other's cards, including in admin monitoring and logs.
- **Built for shared hosting** — PHP 8.2 + MariaDB, no Node, no Redis,
  no permanent WebSocket. Real-time feel comes from short-interval
  polling with tiny no-change responses.
- **Anti-farm economy** — rewards are capped, idempotent and ledger-based;
  duplicate approvals, replayed callbacks and colluding accounts are
  handled by design, not by trust.
- **Telegram-native operations** — a full Admin Center inside the bot:
  user management, payment receipt approval, live game monitoring,
  statistics, broadcasts, topic-based ops logging and scheduled backups.
- **Manual card-to-card payments** — receipt upload, duplicate detection
  by content hash, exactly-once Gem crediting, approve/reject from
  Telegram with an audit trail.
- **Hardened by live use** — versioned asset filenames to defeat WebView
  caches, queue fencing, scheduler locks, backup restore drills and
  extensive local test suites (game engines simulated over thousands of
  hands).

## Tech stack

| Layer | Choice |
|---|---|
| Backend | PHP 8.2, MariaDB |
| Client | Telegram Mini App, vanilla JS/CSS |
| Bot | Telegram Bot API (webhook) |
| Hosting | Shared hosting (cPanel), polling instead of WebSocket |
| Payments | Manual card-to-card with receipt review |

## Status

Live since December 2026, currently at version **3.6.0** (schema v20),
with around 100 registered players in its first weeks and active
development continuing.

## درباره برگا

برگا یک باشگاه کارت داخل تلگرامه؛ حکم چهارنفره و دونفره، شلم و چند بازی
سرگرمی دیگه، با اتاق عمومی و خصوصی، لیگ و مأموریت روزانه، فروشگاه
تزئینی و پنل مدیریت کامل داخل خود ربات. منطق بازی کاملاً سمت سروره و
دست هیچ بازیکنی برای بقیه — حتی مدیر — قابل مشاهده نیست. این ریپو
نمایش عمومی پروژه‌ست و سورس اصلی خصوصی نگه داشته می‌شه.

---

*© Amin Noruzi. All rights reserved. This showcase is published for
portfolio purposes; no license is granted for reuse of the product,
brand or code samples.*
