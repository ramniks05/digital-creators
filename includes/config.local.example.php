<?php
/**
 * Local dev overrides — copy to includes/config.local.php (gitignored).
 *
 *   copy includes\config.local.example.php includes\config.local.php
 */
return [
    'db' => [
        'host' => '127.0.0.1',
        'port' => '3306',
        'name' => 'digital_creators',
        'user' => 'root',
        'pass' => '', // XAMPP default; or your Docker MYSQL_ROOT_PASSWORD
    ],
    // Optional — test WhatsJet thank-you after form submit (never commit real token)
    // 'whatsjet' => [
    //     'api_base' => 'https://whatsapp.digitalcreatorss.com/api',
    //     'vendor_uid' => 'ba3ed3d6-4c9e-4d67-99a1-ce0e13a60cb9',
    //     'api_token' => 'your-token',
    // ],
];