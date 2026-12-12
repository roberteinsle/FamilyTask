# Operations

FamilyOS follows the shared deployment standard: GitHub Actions builds the image and pushes it to `ghcr.io/<owner>/<repo>` (lower case, e.g. `ghcr.io/<owner>/familyos`); Coolify starts `deploy/docker-compose.coolify.yml` and only pulls. PostgreSQL is a separate Coolify resource. Migrations run on container start.

## Environment variables

| Variable | Purpose |
|---|---|
| `APP_URL` | Public URL, e.g. `https://familyos.example.com`. Links in mails and the passkey domain come from here. |
| `APP_NAME` | Name shown in the app, mails and notifications (default `FamilyOS`). The session cookie name derives from it, so changing it signs everyone out once. |
| `APP_KEY` | Never change in production. |
| `ADMIN_EMAIL` | First admin account. |
| `REGISTRATION_OPEN` | `true`: anyone can create an account. `false`: only `ADMIN_EMAIL` and invited people. |
| `TRUST_CLOUDFLARE` | `true` only when the server is reachable through Cloudflare alone (uses `CF-Connecting-IP`). |
| `DB_*` | PostgreSQL resource in Coolify. |
| `MAIL_*` | SMTP for sign-in and invitation mails. |
| `VAPID_PUBLIC_KEY`, `VAPID_PRIVATE_KEY` | Web Push key pair. Generate once with `php artisan push:vapid-keys` and never change it (every browser would have to turn notifications on again). Without keys the app works without push. |
| `VAPID_SUBJECT` | Contact for the push services, `mailto:` address or `https://` URL. Defaults to `APP_URL`. |

The admin area `/admin` should additionally sit behind Cloudflare Access.

## Moving to a new domain

The app was renamed from FamilyTask to FamilyOS. An instance that already runs under another domain moves like this:

1. Before the move: open the app on every device while online, so the offline queue is empty.
2. Set `APP_URL` (and `APP_NAME`) in Coolify to the new values, add the new domain to the `app` service and redeploy.
3. Redirect the old domain with **301** to the same path on the new one, for at least 12 months (Cloudflare redirect rule, not in the app).
4. Move the Cloudflare Access application for `/admin` to the new hostname.

What users notice:

- **Passkeys** are bound to the domain: sign in once with a magic link, then set up a new passkey (the app offers it).
- **Push notifications** and the service worker are bound to the domain: turn notifications on again on the new domain.
- **Installed home screen apps** keep pointing to the old domain: remove them and install the app again from the new domain.
- Magic links and invitations sent before the move point to the old domain. Request a new link if one fails.
