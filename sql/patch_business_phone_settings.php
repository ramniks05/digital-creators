<?php
/**
 * Sync settings table to git canonical contact (run on production after deploy).
 *   php sql/patch_business_phone_settings.php
 */
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/db.php';
require_once dirname(__DIR__) . '/includes/site_contact_canonical.php';

$pdo = db();
$upsert = $pdo->prepare(
    'INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)
     ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)'
);

foreach (dc_site_contact_canonical() as $key => $value) {
    $upsert->execute([$key, $value]);
}

echo "OK: site contact settings synced from includes/site_contact_canonical.php\n";
foreach (dc_site_contact_canonical() as $key => $value) {
    echo "  {$key}={$value}\n";
}