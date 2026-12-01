# API

The PWA uses the JSON API under `/api` with its session cookie (Laravel Sanctum). Native apps will use tokens later. All logic lives in the backend; the API returns the same data the web pages use.

| Method | Path | Purpose |
|---|---|---|
| GET | `/api/me` | Signed-in account, its member and family |
| GET | `/api/family` | Family |
| POST | `/api/family` | Create a family (`family_name`, `name`) |
| PATCH | `/api/family` | Rename (`name`, parents only) |
| GET | `/api/members` | Members; `?since=<ISO 8601>` returns changes since then, including removed members (`deleted_at`) |
| POST | `/api/members` | Add (`name`, `role`: `parent`/`child`, optional `id` as UUID for offline creation) |
| PATCH | `/api/members/{id}` | Change `name`/`role` |
| DELETE | `/api/members/{id}` | Remove (soft delete) |
| POST | `/api/members/{id}/invitation` | Invite an `email` into the member |

## Offline sync

Records use UUIDs chosen by the server or the client, `updated_at` and soft deletes. A client stores `meta.server_time` from the last sync and asks for `?since=` that value next time. Members of other families answer 404.
