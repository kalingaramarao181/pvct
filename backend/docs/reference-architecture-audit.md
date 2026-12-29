# PVCT reference architecture mapping

Audited local reference: `C:\Users\HR Admin\Downloads\E2E_TRACKING`.

| Reference pattern | PVCT implementation |
|---|---|
| `src/App.js` route composition | `pvct/src/App.js` + `src/routes/AppRoutes.js` |
| `PermissionProvider` / permission context | `pvct/src/auth/PermissionContext.js` + `PermissionService.js` |
| `SessionEntry` public/login boundary | `pvct/src/auth/SessionEntry.js` |
| `Secure` protected dashboard boundary | `pvct/src/components/Secure.js` |
| API service modules | `pvct/src/api/auth.js`, `dashboard.js`, `admin.js` |
| PHP root request dispatcher | `backend/index.php` |
| Module `routes.php` files | `backend/modules/auth`, `admin`, `public`, `scoring` |
| Module controllers | Each module `controller.php` |
| Database models | `backend/models` and module-facing services |
| Permission middleware | `backend/middleware/AuthMiddleware.php` |
| Audit / additive changes | `backend/docs`, `backend/migrations` |

The structure follows the reference separation. Tracking-specific employee resources were not copied; PVCT uses tournament, team, player, match, scoring, commentary, registration, payment and public cricket resources instead.
