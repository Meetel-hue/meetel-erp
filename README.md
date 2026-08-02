# Meetel ERP — Phase 1 (CRM + Sales)

Phase 1 of Meetel ERP: Customer Relationship Management and Sales, built as a
hand-rolled PHP MVC application with no framework or Composer dependency, so
it runs on plain XAMPP with zero build step.

**Not included in this phase** (planned for later phases): Inventory,
Purchase, Factory, Accounts, Dispatch.

## Tech Stack

- PHP 8.2, MySQL 8, Apache (XAMPP)
- Custom lightweight MVC (`app/core`) — no external PHP packages required
- Bootstrap 5, Font Awesome, jQuery, Chart.js — via CDN
- **Leaflet.js + OpenStreetMap** for maps (free, no API key needed)
- Browser Geolocation API for GPS check-in/check-out (free, no key needed)

## Folder Structure

```
meetel-erp/
  app/
    controllers/    Request handlers
    models/          Data access (thin PDO wrappers)
    views/           PHP templates (layouts, partials, per-module views)
    helpers/         Global functions, file upload, GPS distance calc
    middlewares/      Auth + role-based access control
    services/         Business logic: flagging, follow-up engine, order flow, no-order rule
    core/            Router, Controller, Model, Database, Auth, Csrf, Validator
    config/          app.php, database.php, routes.php
  public/
    assets/css, assets/js
    uploads/          Visit photos, documents, voice notes (created at runtime)
  database/
    schema.sql
    seed.sql
  cron/
    daily_tasks.php   Flag recalculation, no-order rule, missed follow-ups
  index.php            Front controller
  .htaccess
```

## Installation (XAMPP / Windows localhost)

1. **Copy the project** into your XAMPP web root, e.g. `C:\xampp\htdocs\meetel-erp`.
   (Note: this machine's XAMPP install at `C:\xampp` is missing its `php/`,
   `mysql/`, and `htdocs/` folders — reinstall or repair XAMPP from
   https://www.apachefriends.org/ before continuing.)
2. Start **Apache** and **MySQL** from the XAMPP Control Panel.
3. Create the database and load the schema + sample data using phpMyAdmin
   or the `mysql` CLI:
   ```
   mysql -u root -p < database/schema.sql
   mysql -u root -p < database/seed.sql
   ```
4. Open [app/config/database.php](app/config/database.php) and confirm the
   credentials match your local MySQL (default XAMPP: user `root`, empty
   password).
5. Open [app/config/app.php](app/config/app.php) and set `base_url` to match
   where you placed the project, e.g. `http://localhost/meetel-erp`.
6. Enable `mod_rewrite` in Apache (`httpd.conf` — it's on by default in
   XAMPP) so the `.htaccess` front-controller routing works.
7. Visit `http://localhost/meetel-erp` in your browser.

### Demo Login

| Username     | Password   | Role            |
|--------------|-----------|-----------------|
| `superadmin` | `password` | Super Admin     |
| `admin`      | `password` | Admin           |
| `ravi.sm`    | `password` | Sales Manager   |
| `aman.se`    | `password` | Sales Executive |
| `priya.cm`   | `password` | CRM Manager     |
| `neha.ce`    | `password` | CRM Executive   |

**Change every seeded password immediately** — see "Security Checklist" below.

## Daily Automation (Cron)

Three business rules run on a schedule via `cron/daily_tasks.php`:

1. Recalculate Gold/Green/Blue/Red flags from order recency.
2. Move customers idle 120+ days (`no_order_threshold_days` in `app.php`)
   to **NOT ORDERING** and auto-assign a Sales Executive for a retention visit.
3. Mark overdue pending follow-ups as **missed**.

**Windows (XAMPP) — Task Scheduler:**
```
Program:   C:\xampp\php\php.exe
Arguments: C:\xampp\htdocs\meetel-erp\cron\daily_tasks.php
Trigger:   Daily, e.g. 2:00 AM
```

**Linux (Hostinger/cPanel/VPS) — crontab:**
```
0 2 * * * /usr/bin/php /home/youruser/meetel-erp/cron/daily_tasks.php
```

## Deployment (Hostinger / cPanel / VPS)

1. Upload the project files to your hosting account (e.g. `public_html/meetel-erp`
   or as the document root itself).
2. Create a MySQL database and user via cPanel/hPanel, then import
   `database/schema.sql` followed by `database/seed.sql` via phpMyAdmin.
3. Update [app/config/database.php](app/config/database.php) with the
   hosting-provided DB host/name/user/password.
4. Update `base_url` in [app/config/app.php](app/config/app.php) to your
   live domain, and set `'env' => 'production'`.
5. Ensure the `public/uploads/` directory is writable by the web server
   (`chmod 755` or as required by your host).
6. Set up the daily cron job (see above) via cPanel's "Cron Jobs" section.
7. Force HTTPS and set `cookie_samesite`/`session.cookie_secure` in
   `index.php` if serving over TLS (recommended for production).

## Business Logic Reference

- **Auto follow-up date**: `next_followup = last_order_date + (avg_order_cycle_days - follow_up_buffer_days)`
  (defaults: buffer 5 days, cycle 30 days until history exists). See
  [app/services/FollowupService.php](app/services/FollowupService.php).
- **Flagging (Gold/Green/Blue/Red)**: downgrades automatically based on days
  since last order vs. the customer's average order cycle; upgrades to Gold
  happen when a new order is placed. See
  [app/services/FlaggingService.php](app/services/FlaggingService.php).
- **Order flow**: placing an order (`OrderController::store`) moves the
  customer to Ordered/Gold, auto-assigns a CRM executive if missing, and
  schedules the next follow-up. See
  [app/services/OrderService.php](app/services/OrderService.php).
- **No-order rule**: customers with no order for 120+ days are moved to
  NOT ORDERING and handed to a Sales Executive. See
  [app/services/NoOrderService.php](app/services/NoOrderService.php).

## Security Checklist Before Going Live

- [ ] Change every seeded user's password (`Users` module, or directly in MySQL).
- [ ] Set a strong, unique MySQL password and update `database.php`.
- [ ] Set `'env' => 'production'` and keep `display_errors` off in `index.php`.
- [ ] Serve over HTTPS; set `session.cookie_secure` once TLS is active.
- [ ] Review `public/uploads/.htaccess` — it already blocks script execution
      in that folder; keep it in place after deployment.

## What's Implemented in Phase 1

- Role-based auth (Super Admin, Admin, Sales Manager, Sales Executive, CRM Manager, CRM Executive)
- Dashboard with live stats and Chart.js graphs (status-wise, flag-wise)
- Customer module: CRUD, assignment (sales/CRM executive, territory/area/city/pincode), status log, Gold/Green/Blue/Red flagging
- Sales module: assigned customers, visit planning, GPS check-in/check-out with distance calculation, photo/document/voice-note upload, meeting notes
- CRM module: follow-up queue with complete/reschedule, call logging, auto follow-up engine
- Orders: line-item order entry that drives the order flow and flag upgrade
- Reports: status, not-ordering, pending follow-up, visits, executive-wise, area-wise, orders — filterable by date, printable
- Daily cron job for flag recalculation, no-order rule, and missed follow-ups

## Known Limitations / Not Yet Tested Locally

This environment's XAMPP install does not currently have PHP or MySQL
binaries available, so the application could not be executed or tested
end-to-end here. Before relying on it, run through the installation steps
above on a working XAMPP install and verify each module manually (login,
create/assign a customer, plan and complete a sales visit with GPS
check-in/out, log a call, place an order, run `cron/daily_tasks.php`).
