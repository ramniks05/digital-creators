<?php
/**
 * Confirm live Hostinger-style private config is outside public_html (safe from Git deploy).
 *   php scripts/verify_live_config.php
 */
declare(strict_types=1);

$root = dirname(__DIR__);
$includes = $root . '/includes';
$hostingerPrivate = $root . '/../private/digital_creators_config.php';
$domainPrivate = dirname($root) . '/private/digital_creators_config.php';
$publicLocal = $includes . '/config.local.php';

echo "=== Live config check ===\n";
echo "Site root (public_html): {$root}\n\n";

$ok = true;

if (is_file($hostingerPrivate)) {
    echo "OK: Hostinger private config found:\n     {$hostingerPrivate}\n";
} elseif (is_file($domainPrivate)) {
    echo "OK: Domain private config found:\n     {$domainPrivate}\n";
} else {
    echo "WARN: No private/digital_creators_config.php beside public_html.\n";
    echo "      Live deploy may lose DB credentials if you only use config.local.php.\n";
    $ok = false;
}

if (is_file($publicLocal)) {
    if (is_file($hostingerPrivate) || is_file($domainPrivate)) {
        echo "NOTE: includes/config.local.php exists but is IGNORED while private config is present (safe).\n";
    } else {
        echo "WARN: Using includes/config.local.php inside public_html — Git deploy can delete it.\n";
        $ok = false;
    }
}

try {
    require_once $includes . '/db.php';
    db()->query('SELECT 1');
    echo "OK: Database connection works.\n";
} catch (Throwable $e) {
    echo "FAIL: Database — " . $e->getMessage() . "\n";
    echo "      Fix ../private/digital_creators_config.php (db host, name, user, pass).\n";
    $ok = false;
}

$config = require $includes . '/config.php';
$canonical = !empty($config['public_contact']['use_canonical_only']);
echo $canonical
    ? "OK: Public contact uses git canonical (no admin DB drift).\n"
    : "NOTE: Public contact reads admin settings (SITE_CONTACT_CANONICAL=0).\n";

exit($ok ? 0 : 1);