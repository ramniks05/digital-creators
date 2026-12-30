# Run locally (Windows)

## 1. Prerequisites

- PHP 8.2+ in PATH (`php -v`)
- MySQL/MariaDB on `127.0.0.1:3306` (XAMPP or Docker)

## 2. Database config

```powershell
cd c:\Users\ganes\Downloads\digital_creators_new\digital_creators
copy includes\config.local.example.php includes\config.local.php
```

Edit `includes\config.local.php` — set `db.pass` to match your MySQL root password (XAMPP is often empty).

Create DB + tables (first time only):

```powershell
php sql\seed.php
```

## 3. Health check

```powershell
php scripts\contact_health.php
```

All steps should pass.

## 4. Start the site

```powershell
php -S localhost:8080 -t .
```

Open:

- http://localhost:8080/contact.php
- Admin: http://localhost:8080/admin/login.php (credentials printed when you run `seed.php`, or your existing admin)

## 5. Test contact API

```powershell
curl.exe -X POST http://localhost:8080/api/contact.php ^
  -H "Content-Type: application/json" ^
  -d "{\"name\":\"Local Test\",\"email\":\"you@example.com\",\"phone\":\"9876543210\",\"service\":\"website-development\",\"message\":\"hello\",\"budget\":\"10000\",\"consent\":\"1\"}"
```

Expected: `{"success":true,...}`

## 6. Production contact details (phone, email, address)

Canonical values live in `includes/site_contact_canonical.php` (same as git).

After each deploy on the live server, sync the database:

```powershell
php sql\patch_business_phone_settings.php
```

On **production**, contact details default to git canonical — you do **not** need to change private config for each deploy. See `docs/DEPLOY_HOSTINGER.md`.

Local only (optional): `SITE_CONTACT_CANONICAL=0` or `public_contact.use_canonical_only => false` in `config.local.php` to test admin Settings contact fields.

Optional WhatsJet on local: add `whatsjet` block to `config.local.php` (see example file). Never commit the token.