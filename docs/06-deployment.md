# T8. Deployment and launch (Vercel, free Hobby plan)

Nothing is bought: free Vercel Hobby plan, free `*.vercel.app` subdomain with automatic HTTPS, free
private Vercel Blob store for the contact form, and a free GitHub repository. Only free tools are used.

**Why Vercel and not InfinityFree (iteration 10, decision D7).** The brief allows any free hosting.
InfinityFree needs a manual upload through the File Manager/FTP, shows a browser check page to new
visitors and blocks automated checks; Vercel deploys every `git push` from GitHub automatically, has
HTTPS out of the box, and keeps a list of deployments with logs (easy rollback). The site still runs on
InfinityFree without code changes (MySQL mode) — those steps are kept in the appendix below.

How the same PHP code runs on Vercel:

| Need | InfinityFree (Apache) | Vercel (serverless PHP) |
|---|---|---|
| Entry point / routing | `public/index.php` + `.htaccess` | `api/index.php` (community runtime `vercel-php@0.9.0`, PHP 8.4/8.5) + `routes` in `vercel.json`; same 403 rules as `.htaccess` |
| Static files | Apache | Vercel CDN: `/assets/*` → `public/assets/*`, cached 7 days |
| Contact messages | MySQL table `contact_messages` | Private Vercel Blob store: one JSON file per message, `messages/<ip-hash prefix>/<time>.json`, 90-day TTL + purge |
| Session (CSRF token, time trap, flash) | PHP session file | No shared disk between instances → one encrypted, authenticated cookie `mi_s` (libsodium secretbox) |
| Secrets | `app/config.php` on the server | Encrypted environment variables; `api/config.vercel.php` only reads them |
| Real visitor IP for the rate limit | `REMOTE_ADDR` | `X-Real-IP` set by Vercel's edge |

## 1. GitHub repository
The local repository is pushed to the private GitHub repository `Imekeshova/personal-website`
(branches `main`, `draft-iteration-7`). Settings → *Change visibility* → Public (or add the teacher as a
collaborator) so that the source can be checked.

## 2. Create the Vercel project (once, ~5 minutes)
1. <https://vercel.com/new> → **Import Git Repository** → allow access to `personal-website` → Import.
2. Project name `malika-imekeshova` (gives `https://malika-imekeshova.vercel.app`), Framework Preset
   **Other**, no build command, Root Directory `./`.
3. **Environment Variables** (all three are random/plain values, never committed):
   - `IP_SALT` — random string, at least 32 characters (HMAC key for IP hashes, review R-8)
   - `SESSION_SECRET` — another random string, at least 32 characters (key of the session cookie)
   - `BASE_URL` — `https://malika-imekeshova.vercel.app`
   A random value can be produced with `php -r "echo bin2hex(random_bytes(24));"`.
4. **Deploy**.

## 3. Storage for the contact form
1. Project → **Storage** → **Create** → **Blob** → name `contact-messages`, access **Private** → Create
   → connect to the project (all environments). This adds `BLOB_READ_WRITE_TOKEN`.
2. **Deployments** → latest → **Redeploy** (so the new variable is picked up).
3. Messages are read in Project → Storage → `contact-messages` → `messages/` (open a file to see it).

## 4. HTTPS and protection
HTTPS and the certificate are automatic for `*.vercel.app`; `http://` is redirected to `https://`.
Project → Settings → Deployment Protection: the production domain must be public (default); preview
deployments may stay protected.

## 5. Verify the deployed site
Fill §6 "Deployed-site checks" P-01 … P-08 in `docs/04-testing.md` and take the screenshots listed in
the report (Task #08). The automated e2e suite can also be run against the live URL.

## 6. Tag the release and record launch evidence
```
git tag -a v1.0 -m "Release submitted for TSIS #01"
git push origin main --tags
```
Record the URL, launch date and check results in `docs/launch.json`, then rebuild the report
(`node scripts/build-report.js`).

| Item | Value |
|---|---|
| Public URL | https://malika-imekeshova.vercel.app |
| Final commit | `git rev-parse --short v1.0` |
| Release tag | v1.0 |
| Hosting | Vercel Hobby (free), PHP runtime `vercel-php@0.9.0`, private Vercel Blob |

## 7. Known hosting limitations (Vercel)
- No e-mail sending from the site → messages are read in the Vercel Blob browser.
- Serverless: the first request after a pause starts PHP (~0.3–1 s cold start).
- `vercel-php` is a community runtime (not an official Vercel one); its version is pinned in `vercel.json`.
- The per-session limit uses the encrypted cookie; a visitor who deletes cookies gets a new session,
  so the per-IP limit (3 messages per 10 minutes) is the real spam protection.
- The Hobby plan is for personal, non-commercial projects — this site is one.
- Vercel keeps its own request logs (stated on the privacy page).

## Appendix A. Alternative: InfinityFree (MySQL mode)
### A.1. Create the hosting account
1. Register at <https://dash.infinityfree.com> (use a strong unique password + enable 2FA if offered).
2. **Hosting Accounts → Create Account** → choose a **free subdomain**, e.g. `imekeshova.freedev.app`
   (any free InfinityFree domain extension is fine). Wait until the account status is **Active**.

### A.2. Database for the contact form
1. Account → **MySQL Databases** → create a database (e.g. `site`). Note: *MySQL Host Name*,
   *Database Name* (`if0_XXXXXXXX_site`), *Username* (`if0_XXXXXXXX`), *Password* (Account Details).
2. **phpMyAdmin** → select the database → **SQL** tab → paste `sql/schema.mysql.sql` → **Go**.

### A.3. Prepare and upload files
1. Build the release zip locally: `scripts/release.sh v1.0` → `dist/htdocs-v1.0.zip`.
   (Or download the repository and use the contents of the `public/` folder.)
2. Account → **File Manager** → open `htdocs/` → delete the default `index2.html` if present.
3. Upload the zip contents into `htdocs/` (File Manager "Upload & Unzip", or FTP with FileZilla using
   the *FTP Details* page). Result: `htdocs/index.php`, `htdocs/.htaccess`, `htdocs/app/`,
   `htdocs/assets/`, `htdocs/content/`.
   ⚠ Make sure `.htaccess` was uploaded (hidden files!).
4. In File Manager create `htdocs/app/config.php` by copying `app/config.example.php` and fill in:
   - `base_url` → `https://YOUR-SUBDOMAIN.freedev.app`
   - `dsn` → `mysql:host=<MySQL Host Name>;dbname=<Database Name>;charset=utf8mb4`
   - `user`, `pass` → from the control panel
   - `ip_salt` → a random string of at least 16 characters (the form refuses to store messages while it is a placeholder — review R-8)
   This file exists **only on the server**; it is never committed or submitted.

### A.4. HTTPS
1. Control panel → **SSL Certificates** → request a free certificate for the subdomain
   (InfinityFree subdomains on `freedev.app` / similar usually get SSL automatically; if the padlock is
   already shown, nothing to do).
2. Open `http://YOUR-SUBDOMAIN…/` → it must redirect to `https://…/kk/` (rule in `.htaccess`).
   New DNS/SSL may take up to a few hours to propagate.

### A.5 InfinityFree limitations
- Free plan: no `mail()` → messages are read in phpMyAdmin, no e-mail notifications.
- InfinityFree may show a short browser check ("security challenge") to new visitors and blocks some
  automated tools (curl, uptime monitors). This is the host's anti-bot system, not the site.
- Daily hit limits and occasional downtime on the free plan; no SLA.
- No cron → messages older than 90 days are deleted by the application itself after each new message
  (review R-4); if no new messages arrive, old ones stay until the next one (or a manual SQL command).
- No SSH / server-side Git → updates are uploaded through File Manager/FTP.
