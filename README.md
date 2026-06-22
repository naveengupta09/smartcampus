# SmartCampus - Pure PHP College Portal

A college website and admin panel built with plain PHP, MySQL, HTML, CSS, and JavaScript. This project no longer uses Laravel, Composer, Artisan, Node, Vite, or any framework build step.

## Technology

- PHP 7.3+ / PHP 8.x
- MySQL or MariaDB through PDO
- Apache with `.htaccess` clean URL routing
- Admin-managed SMTP settings stored in the `settings` table

## Main Structure

```text
smartcampus/
  admin/                 Admin panel
  assets/                Static images and downloadable files
  config/config.php      Database bootstrap, helpers, and mail sender
  css/                   Frontend styles
  includes/              Frontend header/footer
  js/                    Frontend scripts
  uploads/               Admin uploaded files
  database_import.sql    Pure PHP schema and seed data
  import_database.php    Browser-based database installer
  .env                   Database credentials
  .htaccess              Apache routing/security rules
```

## Local Setup

1. Put the folder in `C:\xampp\htdocs\smartcampus`.
2. Start Apache and MySQL in XAMPP.
3. Open `http://localhost/smartcampus/import_database.php`.
4. Fill the database form and run the import.
5. Open:
   - Frontend: `http://localhost/smartcampus/`
   - Admin: `http://localhost/smartcampus/admin/login`

## Default Admin

- Email: `admin@letscraftfuture.com`
- Mobile: `9999999999`
- Password: `admin123`
- PIN: `123456`

Change these credentials from the admin profile after first login.

## SMTP Setup

SMTP is configured from `Admin Panel > Global Settings > SMTP Settings`.

The contact and grievance forms save entries to the dashboard and send:

- A customized notification email to the admin mailbox
- A customized acknowledgement email to the form submitter

The admin notification mailbox is resolved from `email`, then `header_email`, then `smtp_from_address`, with a final fallback to `letscraftfuture@gmail.com`.
