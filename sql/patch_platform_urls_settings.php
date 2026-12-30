<?php
/**
 * Set default platform URLs in settings (run once on production if needed).
 *   php sql/patch_platform_urls_settings.php
 */
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/db.php';

$pdo = db();
$upsert = $pdo->prepare(
    'INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)
     ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)'
);
$upsert->execute(['platform_smartbiz_url', 'https://smartbiz.digitalcreatorss.com/']);
$upsert->execute(['platform_whatsapp_url', 'https://whatsapp.digitalcreatorss.com/']);

echo "OK: platform URLs saved in settings\n";