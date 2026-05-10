# Native PHP CMS Platform (XAMPP Ready)

## Stack
- PHP Native (No Laravel / No MVC framework)
- MySQL + PDO prepared statements
- Bootstrap 5 RTL
- jQuery + Ajax CRUD

## Modules Included
- Authentication (login/logout)
- Admin dashboard with analytics counters
- Posts CRUD (Ajax)
- Pages / Users / Roles / Permissions tables (DB schema ready)
- Media manager foundations with secure upload helper
- FAQ, SEO fields, Notifications, Chatbot, Settings, Comments tables
- CSRF + XSS protections

## Run on XAMPP
1. Copy project to `htdocs/Edplatform`.
2. Import `sql/schema.sql` in phpMyAdmin.
3. Ensure Apache and MySQL are running.
4. Open:
   - Frontend: `http://localhost/Edplatform/public`
   - Admin Login: `http://localhost/Edplatform/public/admin/login.php`
5. Default admin:
   - `admin@example.com`
   - `password`

## Project Structure
- `app/` core, config, helpers
- `api/` Ajax endpoints
- `public/` frontend and admin panel
- `sql/` database schema
