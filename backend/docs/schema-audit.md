# PVCT schema audit

Audited against the live MariaDB `pvct` database on 2026-12-28. Runtime is PHP 8.0.30 and MariaDB 10.4.32. The database contains 55 InnoDB tables and existing records; no tables were dropped, renamed, truncated, or reseeded.

| Requirement | Existing source of truth | Status |
|---|---|---|
| Identity, sessions, refresh and rate limiting | `users`, `roles`, `user_roles`, `user_sessions`, `refresh_tokens`, `auth_rate_limits` | Present; protected auth service remains to be wired. |
| Tournaments and seasons | `tournaments`, `tournament_seasons`, `tournament_formats`, `tournament_rules`, `tournament_groups` | Present. |
| Teams, roster and registrations | `teams`, `team_registrations`, `team_players`, `team_invitations`, `players` | Present; provisional-player workflow needs an additive migration because personal fields are required. |
| Matches and lineups | `matches`, `match_officials`, `playing_xi`, `toss_details`, `innings` | Present. |
| Authoritative scoring | `deliveries`, `delivery_extras`, `wickets`, `innings_state`, `delivery_reversals`, `idempotency_keys`, `scorer_leases` | Strong foundation; scoring service must use transaction, row lock and expected version. |
| Live publication | `realtime_outbox`, `commentaries`, `match_events` | Present; frontend is snapshot/polling compatible. |
| Public content | `announcements`, `points_table`, `awards`, `gallery_albums`, `gallery_media` | Present; public routes use allowlisted DTOs. |
| User-player linking | No `user_player_links` table found | Add only after backup/test DB validation; never infer links from names or phone alone. |

The live database was read only. Future migrations must be additive, versioned and tested against a disposable copy first. Back up with `mysqldump pvct > pvct-backup-YYYYMMDD.sql`, validate foreign keys and row counts, and never expose the dump or config through Apache.
