# Local Development Setup Plan — Senior Software Developer

## Role
Senior Software Developer — responsible for the local WordPress + WooCommerce development environment, infrastructure, version control, and deployment-readiness planning.

## Constraint
Do NOT touch the live Hostinger site. Everything is built and tested locally on Windows XAMPP (`C:\xampp\htdocs\marinemart` / `http://localhost/marinemart`, PHP `8.5.12`, WordPress `7.1.5`, MySQL `marinemart`) first. Never store live credentials in any project file.

See [00-FINAL-CONSOLIDATED-PLAN.md](00-FINAL-CONSOLIDATED-PLAN.md) for the updated unified XAMPP Phase 0–7 execution specification.

---

## Recommended Local Stack: LocalWP (Primary) + XAMPP (Fallback)

**Why LocalWP:** Built specifically for WordPress. One-click install, automatic PHP/MySQL version switching, built-in WP-CLI, easy SSL, one-click export for migration to live later.

**Why XAMPP as fallback:** If LocalWP cannot be installed on this Windows 11 machine, XAMPP gives full control over Apache, PHP, and MySQL.

---

## Step-by-Step Local Setup

### 1. Install LocalWP
- Download LocalWP from localwp.com (free)
- Install on Windows 11
- Create a new site named "marinemart"
- Choose: WordPress, Preferred setup (PHP 8.1+, MySQL 8.0+, Apache/Nginx)
- Admin user: create a local admin (not the live site credentials)
- Site URL: `http://marinemart.local` (LocalWP provides `.local` domain automatically)

### 2. Alternative: XAMPP Setup (if LocalWP fails)
- Install XAMPP (Apache + MySQL + PHP 8.1+)
- Create database `marinemart` via phpMyAdmin
- Download WordPress from wordpress.org, extract to `htdocs/marinemart/`
- Run `wp-config.php` setup with database credentials
- Site URL: `http://localhost/marinemart/`

### 3. PHP & MySQL Requirements
| Component | Version | Notes |
|---|---|---|
| PHP | 8.1 or 8.2 | WordPress 6.x requirement |
| MySQL | 8.0+ | Required by WooCommerce |
| Apache/Nginx | Latest stable | LocalWP handles this |
| WordPress | 6.x latest | Install via LocalWP |
| WooCommerce | Latest | Install via WP admin |
| Elementor | Latest free/Pro | Install via WP admin |

### 4. Directory Structure (on your machine)
```
C:\Users\hm901\Desktop\marinemart/
├── localwp-site/          (or XAMPP htdocs/marinemart/)
│   ├── app/
│   ├── conf/
│   └── logs/
├── templates/             (Elementor kit JSON files — already present)
├── screenshots/           (Template kit preview images — already present)
├── backups/               (Database and file backups — create here)
├── exports/               (Site export for migration to live)
└── docs/                  (This plan and all agent documents)
```

### 5. Version Control
- Initialize Git in `C:\Users\hm901\Desktop\marinemart/`
- `.gitignore` should exclude: `localwp-site/app/` (WP core), `vendor/`, `node_modules/`, `.local/`, database dumps with credentials
- Commit the plan documents, template kit, and any custom code
- Do NOT commit live site credentials or `.env` files with passwords

### 6. SSL / HTTPS (Local)
- LocalWP provides local SSL automatically via `mkcert`
- If using XAMPP, generate a self-signed certificate or use `mkcert`
- HTTPS is recommended to test WooCommerce checkout flows properly

### 7. Email (Local)
- LocalWP has a mail catcher or you can configure a local SMTP
- WooCommerce order emails will be captured locally — no real emails sent during development

### 8. Backup Strategy
- Database backup: weekly or before major changes (via WP-CLI or phpMyAdmin)
- File backup: copy the entire site folder to `backups/` before template import or plugin changes
- Export: LocalWP can export the site as a zip for later upload to the live host

### 9. Port Conflicts
- WordPress normally uses port 80 (HTTP) and 443 (HTTPS)
- If another app uses port 80 (Skype, IIS, another XAMPP), LocalWP will auto-assign an alternate port
- MySQL default port 3306 — ensure no other MySQL instance is running

### 10. Migration Path to Live (Future)
Once local site is complete and approved:
1. Export from LocalWP (All-in-One WP Migration plugin or LocalWP export)
2. Upload to live hosting (Hostinger)
3. Replace live site domain and URLs in database
4. Re-enter live site credentials (the ones you provided) at migration time — not now

---

## Risks & Mitigations
| Risk | Mitigation |
|---|---|
| Template kit requires Elementor Pro | Check each JSON for `elementor_pro_required` before import; use free alternatives where Pro is needed |
| PHP version mismatch | Use LocalWP's PHP version switcher to test 7.4, 8.0, 8.1, 8.2 |
| Port 80 already in use | Let LocalWP assign alternate port, or stop conflicting service |
| Credentials leaked | Never commit live site email/password to Git; keep in memory files only |
| Local-to-live URL breakage | Use search-replace plugin (Better Search Replace) when migrating |

---

## Next Step for Dev Team
Once this environment is running, the developer team installs WordPress core, activates Elementor + WooCommerce, and begins importing templates.
