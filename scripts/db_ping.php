<?php
declare(strict_types=1);
foreach (['', 'caratflow_root', 'root'] as $pass) {
    try {
        new PDO('mysql:host=127.0.0.1;port=3306;charset=utf8mb4', 'root', $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        echo "OK: root with pass " . ($pass === '' ? '(empty)' : $pass) . "\n";
        exit(0);
    } catch (Throwable $e) {
        echo "fail (" . ($pass === '' ? 'empty' : $pass) . "): " . $e->getMessage() . "\n";
    }
}
exit(1);