# FUD Fire Service — Online Disaster Report Management System (ODRMS)

A 3-tier web application for the **Federal University Dutse Fire Service Department**
that replaces the manual incident logbook. Students and staff report incidents
(fires, floods, gas leaks, accidents, etc.) with photo evidence, receive a tracking
reference, and fire officers manage and respond to those reports from a secure
dashboard.

- **Presentation:** HTML5, CSS3, vanilla JavaScript, Bootstrap 5, Chart.js
- **Business logic:** Core PHP (no framework), PDO prepared statements
- **Data:** MySQL / MariaDB

---

## 1. Features

### Public (no login)
- **Landing page** with emergency hotline, call-to-action, and live resolved-incident stats.
- **Report form** — reporter details, incident type, campus location, description, incident date/time, and multiple image uploads with live preview and client-side validation. Returns a unique reference code (e.g. `ODR-7F3K9A`).
- **Tracking page** — enter a reference code to see current status (Pending / In Progress / Resolved).
- **Help page** — user manual.

### Admin / Fire Officer (authenticated)
- Session-based login with hashed passwords (`password_hash` / `password_verify`) and 30-minute idle timeout.
- **Dashboard** with summary cards, plus a searchable/filterable incident table (status, type, date range, location) powered by AJAX — no full page reloads.
- **Report detail** view with images, status updates, response notes, officer assignment, and a full audit log.
- **Analytics** page — incidents by type and by month using Chart.js.
- **Report generation** — print-friendly / "Save as PDF" view for a single report or a filtered date range.

---

## 2. Folder Structure

```
odrms/
├── index.php               # Public landing page
├── report.php              # Public incident report form
├── track.php               # Public status tracking page
├── help.php                # User manual / help
├── README.md
│
├── config/
│   ├── config.php          # App constants, session bootstrap + timeout
│   └── database.php        # PDO connection (singleton)
│
├── includes/
│   ├── functions.php       # Helpers: sanitization, validation, uploads, badges
│   ├── auth.php            # Login/logout, require_login guard
│   ├── header.php          # Public page header/navbar
│   └── footer.php          # Public page footer
│
├── api/                    # JSON endpoints (fetch/AJAX targets)
│   ├── submit_report.php   # Create report + handle image uploads
│   ├── track.php           # Look up status by reference code
│   ├── login.php           # Authenticate officer
│   ├── get_reports.php     # Filtered/searchable report list (dashboard)
│   ├── update_status.php   # Change status + add response note
│   └── get_analytics.php   # Chart data (by type, by month)
│
├── admin/
│   ├── login.php           # Login page
│   ├── logout.php          # Destroy session
│   ├── dashboard.php       # Summary cards + incident table
│   ├── report_detail.php   # Full report view + status/notes
│   ├── analytics.php       # Chart.js analytics
│   ├── print_report.php    # Printable / PDF-exportable report
│   └── includes/
│       ├── admin_header.php
│       └── admin_footer.php
│
├── assets/
│   ├── css/style.css       # Fire-service theme on top of Bootstrap 5
│   └── js/
│       ├── main.js         # Public form validation + image preview
│       └── dashboard.js    # AJAX filtering/search + charts
│
├── uploads/                # Uploaded evidence images (writable)
│   └── .htaccess           # Blocks execution of scripts in this folder
│
└── database/
    └── schema.sql          # CREATE TABLE + seed data
```

---

## 3. Setup on XAMPP (Apache + MySQL + phpMyAdmin)

### Prerequisites
- [XAMPP](https://www.apachefriends.org/) with PHP 8.0+ and MySQL/MariaDB.

### Steps

1. **Copy the project** into your XAMPP web root and name the folder `odrms`:
   - Windows: `C:\xampp\htdocs\odrms`
   - macOS: `/Applications/XAMPP/htdocs/odrms`
   - Linux: `/opt/lampp/htdocs/odrms`

   > The app assumes it lives at `/odrms`. If you use a different folder name,
   > update `BASE_URL` in `config/config.php` to match.

2. **Start Apache and MySQL** from the XAMPP Control Panel.

3. **Create the database:**
   - Open phpMyAdmin at `http://localhost/phpmyadmin`.
   - Click the **Import** tab, choose `database/schema.sql`, and run it.
   - This creates the `fud_odrms` database with all tables and seed data.

   *(Alternatively, from a terminal:*
   `mysql -u root -p < database/schema.sql` *)*

4. **Configure the DB connection** in `config/database.php` if your MySQL
   credentials differ from the XAMPP defaults (`root` with an empty password).

5. **Make the uploads folder writable** (macOS/Linux):
   ```bash
   chmod -R 775 uploads
   ```
   On Windows with default XAMPP this usually works out of the box.

6. **Open the app:** `http://localhost/odrms/`

---

## 4. Default Login Credentials

All seeded accounts use the password **`Passw0rd!`** — change them after first login.

| Role         | Username     | Password    |
|--------------|--------------|-------------|
| Super Admin  | `superadmin` | `Passw0rd!` |
| Admin        | `admin`      | `Passw0rd!` |
| Officer      | `aisha`      | `Passw0rd!` |

Admin login page: `http://localhost/odrms/admin/login.php`

---

## 5. Security Notes

- **SQL injection:** every query uses PDO prepared statements with bound parameters.
- **Passwords:** stored as bcrypt hashes via `password_hash()`; verified with `password_verify()`.
- **Sessions:** HTTP-only cookies, `SameSite=Lax`, and a 30-minute idle timeout.
- **File uploads:** real MIME-type detection (`finfo`), a 3 MB per-file / 5-file limit, JPG/PNG/WEBP only, randomized filenames to prevent overwrite and path traversal, and an `.htaccess` in `/uploads` that blocks script execution.
- **XSS:** all dynamic output is escaped with `htmlspecialchars()` via the `e()` helper.
- **Input:** validated and sanitized on both the client (JS) and the server (PHP).

> For production: set `display_errors` to `0` in `config/config.php`, serve over
> HTTPS (and set the session cookie `secure` flag), and change all seeded passwords.

---

## 6. Database Schema Summary

| Table              | Purpose                                                        |
|--------------------|----------------------------------------------------------------|
| `users`            | Officer / admin / super-admin accounts                         |
| `reporters`        | People who file reports (no login)                             |
| `incident_reports` | Core incident records with status + reference code             |
| `report_images`    | Uploaded evidence photos (many per report)                     |
| `response_logs`    | Audit trail of officer notes and status changes                |

Foreign keys enforce referential integrity; indexes exist on `status`,
`incident_type`, `incident_datetime`, and `created_at` for fast filtering.
