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

Optional WhatsJet on local: add `whatsjet` block to `config.local.php` (see example file). Never commit the token.