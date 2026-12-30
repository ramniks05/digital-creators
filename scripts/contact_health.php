<?php
/**
 * Diagnose contact form /api/contact failures (run on server from public_html):
 *   php scripts/contact_health.php
 */
declare(strict_types=1);

$root = dirname(__DIR__);
chdir($root);

echo "=== Contact form health ===\n\n";

echo "1) Load config.php ... ";
try {
    $config = require $root . '/includes/config.php';
    if (!is_array($config)) {
        echo "FAIL (private config must return an array)\n";
        exit(1);
    }
    echo "OK\n";
} catch (Throwable $e) {
    echo "FAIL: " . $e->getMessage() . "\n";
    exit(1);
}

echo "2) Database ... ";
try {
    require_once $root . '/includes/db.php';
    $pdo = db();
    $pdo->query('SELECT 1');
    echo "OK\n";
} catch (Throwable $e) {
    echo "FAIL: " . $e->getMessage() . "\n";
    echo "   Fix the db block in private digital_creators_config.php\n";
    exit(1);
}

echo "3) leads table ... ";
try {
  $cols = $pdo->query('SHOW COLUMNS FROM leads')->fetchAll(PDO::FETCH_COLUMN);
    echo "OK (" . count($cols) . " columns)\n";
    $hasSource = in_array('source', $cols, true);
    $hasConsent = in_array('consent_at', $cols, true);
    echo "   source column: " . ($hasSource ? 'yes' : 'no') . ", consent_at: " . ($hasConsent ? 'yes' : 'no') . "\n";
    if ($hasSource xor $hasConsent) {
        echo "   WARN: run migration to add both source and consent_at, or neither\n";
    }
} catch (Throwable $e) {
    echo "FAIL: " . $e->getMessage() . "\n";
    exit(1);
}

echo "4) site_enquiry includes ... ";
try {
    require_once $root . '/includes/site_enquiry.php';
    echo "OK\n";
} catch (Throwable $e) {
    echo "FAIL: " . $e->getMessage() . "\n";
    exit(1);
}

echo "5) WhatsJet ... ";
require_once $root . '/includes/whatsjet.php';
$wj = whatsjet_config();
echo ($wj['enabled'] ? 'enabled' : 'disabled') . "\n";
echo "   api_base: " . ($wj['api_base'] !== '' ? $wj['api_base'] : '(empty)') . "\n";
echo "   vendor_uid: " . ($wj['vendor_uid'] !== '' ? 'set' : 'missing') . "\n";
echo "   api_token: " . ($wj['api_token'] !== '' ? 'set' : 'missing') . "\n";

echo "\n6) Simulated post-save (lead_id=0, no HTTP) ... ";
try {
    site_enquiry_after_website_form(0, [
        'name' => 'Health Check',
        'email' => 'health@example.com',
        'phone' => '9876543210',
        'service' => 'website-development',
        'message' => 'CLI test',
        'budget' => '0',
    ]);
    echo "OK (check error_log for whatsjet HTTP if enabled)\n";
} catch (Throwable $e) {
    echo "FAIL: " . $e->getMessage() . "\n";
    exit(1);
}

echo "\nAll checks passed. If the site still returns 500, open hPanel Error log and search Contact form / PHP Fatal.\n";