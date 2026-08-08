# Nigerian Crime Reporting & Management System (NCRMS)

NCRMS is a PHP/MySQL project foundation for a future crime reporting and case-management system. It is a software demo and has no connection to an official police system unless formally authorized and integrated.

## Technologies

PHP 8+, MySQL/MariaDB, HTML5, CSS3, JavaScript, Bootstrap 5, Font Awesome, and XAMPP.

## Folder structure

`config/` holds server-side configuration; `controllers/`, `models/`, `views/`, and `middleware/` are reserved for application code. Public assets are in `public/`; uploaded evidence will belong in `uploads/evidence/`. The `citizen/`, `police/`, and `admin/` areas are reserved for future portals. `lang/` contains translations and `database/database.sql` contains the schema and seed data.

## XAMPP installation and setup

1. Install XAMPP with PHP 8+ and start **Apache** and **MySQL** in the XAMPP Control Panel.
2. Copy `crime-report-system` into your XAMPP `htdocs` directory.
3. Open phpMyAdmin, choose **Import**, and import `database/database.sql`. It creates the `ncrms` database and seed data.
4. Local XAMPP defaults use host `127.0.0.1`, port `3306`, database `ncrms`, and user `root`. Set `NCRMS_DB_HOST`, `NCRMS_DB_PORT`, `NCRMS_DB_NAME`, `NCRMS_DB_USER`, and `NCRMS_DB_PASSWORD` environment variables if yours differ.
5. Visit `http://localhost/crime-report-system/`.

## Current features

- Responsive landing page with English/Hausa navigation text
- PDO connection factory configured for UTF-8 and native prepared statements
- Relational database foundation with indexed foreign keys
- Seeded roles and crime categories
- Secure citizen-only registration, login, logout, CSRF protection, role-based access control, protected placeholders, citizen profile editing, and password changes

## Authentication setup

For a fresh installation, import `database/database.sql`. If you imported the Step 1 schema previously, run `database/migrate_step2.sql` once in phpMyAdmin instead. Public registration creates only **Citizen** accounts. To make a local administrator, run `php database/seed_admin.php` from the project directory and follow the prompts; this CLI-only development helper must be removed or protected before production. Police Officer accounts are intentionally not created through public registration.

## Next development steps

Add authentication and role authorization, protected citizen/police/admin areas, report submission and tracking, secure evidence uploads, notifications, audit controls, validation, and tests. Do not expose personal data or use this project as an emergency service.
