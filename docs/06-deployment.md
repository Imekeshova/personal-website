# T8. Deployment and launch (InfinityFree)

Nothing is bought: free InfinityFree hosting + free subdomain + free SSL.

## 1. Create the hosting account
1. Register at <https://dash.infinityfree.com> (use a strong unique password + enable 2FA if offered).
2. **Hosting Accounts → Create Account** → choose a **free subdomain**, e.g. `imekeshova.freedev.app`
   (any free InfinityFree domain extension is fine). Wait until the account status is **Active**.

## 2. Database for the contact form
1. Account → **MySQL Databases** → create a database (e.g. `site`). Note: *MySQL Host Name*,
   *Database Name* (`if0_XXXXXXXX_site`), *Username* (`if0_XXXXXXXX`), *Password* (Account Details).
2. **phpMyAdmin** → select the database → **SQL** tab → paste `sql/schema.mysql.sql` → **Go**.

## 3. Prepare and upload files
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
   - `ip_salt` → a random string of at least 16 characters (the form refuses to store messages while it is the placeholder — review R-8)
   This file exists **only on the server**; it is never committed or submitted.

## 4. HTTPS
1. Control panel → **SSL Certificates** → request a free certificate for the subdomain
   (InfinityFree subdomains on `freedev.app` / similar usually get SSL automatically; if the padlock is
   already shown, nothing to do).
2. Open `http://YOUR-SUBDOMAIN…/` → it must redirect to `https://…/` and show the language entry page (rule in `.htaccess`).
   New DNS/SSL may take up to a few hours to propagate.

## 5. Verify the deployed site
Fill §6 "Deployed-site checks" P-01 … P-08 in `docs/04-testing.md` and take screenshots:
1. Home in kk, ru, en (desktop) — dark theme; one in light theme.
2. Phone screenshots: home + open menu + interests tabs + form error.
3. Form success message + the new row in phpMyAdmin (blur the e-mail column in the screenshot).
4. 404 page and privacy page.
5. Browser padlock / certificate dialog showing HTTPS.

## 6. Tag the release and record launch evidence
```
git tag -a v1.0 -m "Release submitted for TSIS #01"
git push origin main --tags
```
Record below:

| Item | Value |
|---|---|
| Public URL | https://_____.freedev.app |
| Final commit | `git rev-parse --short v1.0` → ______ |
| Release tag | v1.0 |
| Launch date | __.12.2026 |
| Hosting | InfinityFree free plan, PHP 8.x, MySQL 8 |

## 7. Known hosting limitations
- Free plan: no `mail()` → messages are read in phpMyAdmin, no e-mail notifications.
- InfinityFree may show a short browser check ("security challenge") to new visitors and blocks some
  automated tools (curl, uptime monitors). This is the host's anti-bot system, not the site.
- Daily hit limits and occasional downtime on the free plan; no SLA.
- No cron → the 90-day message deletion is a manual SQL command (see `sql/schema.mysql.sql`).
- No SSH / server-side Git → updates are uploaded through File Manager/FTP.
