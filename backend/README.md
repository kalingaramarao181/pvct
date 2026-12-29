# PVCT Core PHP API

## Structure

`index.php` is the only front controller. `routes/` contains API paths, `controllers/` handles HTTP input/output, `models/` contains prepared PDO queries, `services/` contains authentication/business rules, `middleware/` protects routes, and `config/` contains environment/database configuration.

## Start

1. Keep this project at `C:\xampp\htdocs\PVCT`.
2. Start Apache and MySQL in XAMPP.
3. Copy `.env.example` to `.env` and set database values if they differ from the local defaults.
4. Check `GET http://localhost/PVCT/index.php/api/v1/health`.

## Authentication API

`POST /api/v1/auth/login` with JSON `{ "email": "...", "password": "..." }` returns an access token and refresh token. The password is verified using the existing `users.password_hash` column. The access token is a random bearer token whose SHA-256 hash is stored as the session identifier in `user_sessions`; refresh tokens are hashed in `refresh_tokens`.

`POST /api/v1/auth/refresh` with `{ "refresh_token": "..." }` rotates the refresh token and creates a new access session. The old refresh token and session are revoked.

Send `Authorization: Bearer <access_token>` to `GET /api/v1/auth/me`, `GET /api/v1/admin/me`, or `POST /api/v1/auth/logout`.

No production/demo credentials are included. Use an existing account only in local development, or create a user through a controlled admin seed process. Do not expose database dumps or `.env` publicly.

## Resource access catalog

Run `migrations/20261228_pvct_resource_access_catalog.sql` against the `pvct` database after taking a backup. This additive migration creates the cricket resource catalog, role permission matrix, and per-user override tables, and seeds the default cricket resources for the existing roles.

After applying it, Main Admin endpoints are:

- `GET|POST /api/v1/admin/resources`
- `GET|PUT|DELETE /api/v1/admin/resources/{id}`
- `GET|PUT /api/v1/admin/resources/{id}/permissions`
- `GET|PUT /api/v1/admin/users/{id}/permissions`

These endpoints require the existing `permissions.manage` permission. The React Main Admin Permissions screen uses these APIs for resource catalog CRUD.

## Local role accounts

For local testing, run `migrations/20261229_pvct_demo_role_users.sql`. It creates Tournament Admin, Scorer, Captain, Player, and Public Viewer accounts and assigns each account its role. The migration contains development-only passwords; change or remove these accounts before any deployment.

For tournament-scoped teams, run `migrations/20261229_team_tournament_scope.sql` after the resource migration. It adds tournament ownership, captain assignment, and team status fields. Existing teams are attached to the first tournament and their current owner is used as captain for continuity.

For public captain registration drafts, run `migrations/20261229_public_team_registration_drafts.sql`. Share links use `/register/tournament/{tournament_id}`. The form auto-saves locally and to the draft endpoint, then creates the captain account, team registration, and players in one transaction on final submission.
