# Hostinger deploy — config must not live in `public_html`

Git deploy **replaces** `domains/digitalcreatorss.com/public_html`. Any file only under `public_html` (including `includes/config.local.php`) can be **deleted on every deploy**.

## Safe (never overwritten by Git)

| Path | Purpose |
|------|---------|
| `domains/digitalcreatorss.com/private/digital_creators_config.php` | Live DB password, WhatsJet token, etc. |

Create this file **once** in hPanel File Manager. Do **not** commit it. Do **not** put it inside `public_html`.

Minimum example (only change what you already use on live):

```php
<?php
return [
    'db' => [
        'host' => 'localhost',
        'port' => '3306',
        'name' => 'u922228303_digitalcreator',
        'user' => 'u922228303_digitalcreator',
        'pass' => 'YOUR_MYSQL_PASSWORD',
    ],
    'whatsjet' => [
        'api_base' => 'https://whatsapp.digitalcreatorss.com/api',
        'vendor_uid' => 'YOUR_VENDOR_UID',
        'api_token' => 'YOUR_API_TOKEN',
    ],
];
```

New code releases **merge** into this file via `array_replace_recursive` — you do **not** need to add new keys for every deploy unless you want overrides.

## Unsafe on live

- `public_html/includes/config.local.php` — ignored when private config exists; may still be wiped by deploy.

## After each Git deploy (SSH)

```bash
cd ~/domains/digitalcreatorss.com/public_html
php sql/patch_business_phone_settings.php
php sql/patch_platform_urls_settings.php
php scripts/contact_health.php
```

Contact page phone/email/address come from `includes/site_contact_canonical.php` in git by default — **no config file edit required**.

## Verify private config is loaded

```bash
cd ~/domains/digitalcreatorss.com/public_html
php scripts/verify_live_config.php
```