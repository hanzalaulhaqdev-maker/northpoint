# NorthPoint Property Recovery — website

Full-stack site for a property restoration company (Ontario).
HTML5 · CSS3 · JavaScript (jQuery) · Bootstrap 5 · PHP (PDO) · MySQL

## Features
- Responsive single-page marketing site (Bootstrap grid + custom editorial theme)
- Emergency request form with jQuery AJAX submit, inline validation feedback
- Server-side validation, CSRF tokens, honeypot spam trap, prepared statements
- MySQL storage of inquiries (`is_emergency` auto-flagged from the service type)
- Staff dashboard: login (bcrypt), filter by status, mark read / archive
- Scroll-reveal animations, scrollspy-style nav highlighting, reduced-motion support

## Setup (XAMPP / WAMP / LAMP)
1. Copy the `northpoint` folder into your web root (e.g. `htdocs/northpoint`).
2. Create the database: import `database.sql` via phpMyAdmin
   (or run: `mysql -u root < database.sql`).
3. Edit `config/db.php` — set `DB_USER` / `DB_PASS` for your environment.
4. Visit `http://localhost/northpoint/install.php` once to create the admin
   account (admin / ChangeMe!2026), then **delete `install.php`**.
5. Open `http://localhost/northpoint/` — done. Staff dashboard lives at
   `http://localhost/northpoint/admin/`.

## Structure
```
northpoint/
├── index.php              # homepage + emergency form
├── database.sql           # schema
├── install.php            # one-time admin creation (delete after use)
├── config/db.php          # PDO connection, CSRF, auth helpers
├── includes/              # header / footer partials
├── api/inquiry.php        # JSON endpoint (validation + insert)
├── admin/                 # login, dashboard, logout
└── assets/
    ├── css/style.css      # theme layer over Bootstrap
    ├── js/main.js         # nav, reveal, AJAX form
    └── img/               # photography
```

## Before going live
- Replace the placeholder photography in `assets/img/` with your own licensed shots.
- Change the phone number (1-800-555-0199), insurer list and testimonials.
- Set real DB credentials, force HTTPS, and change the admin password.
- Add rate limiting / a CAPTCHA on the form if it starts attracting spam.
