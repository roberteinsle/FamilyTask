# Operations

FamilyTask follows the shared deployment standard: GitHub Actions builds the image and pushes it to `ghcr.io/<owner>/familytask`; Coolify starts `deploy/docker-compose.coolify.yml` and only pulls. PostgreSQL is a separate Coolify resource. Migrations run on container start.

## Environment variables

| Variable | Purpose |
|---|---|
| `APP_URL` | Public URL, e.g. `https://familytask.example.com`. Links in mails and the passkey domain come from here. |
| `APP_KEY` | Never change in production. |
| `ADMIN_EMAIL` | First admin account. |
| `REGISTRATION_OPEN` | `true`: anyone can create an account. `false`: only `ADMIN_EMAIL` and invited people. |
| `TRUST_CLOUDFLARE` | `true` only when the server is reachable through Cloudflare alone (uses `CF-Connecting-IP`). |
| `DB_*` | PostgreSQL resource in Coolify. |
| `MAIL_*` | SMTP for sign-in and invitation mails. |

The admin area `/admin` should additionally sit behind Cloudflare Access.
