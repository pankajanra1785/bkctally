<?php
require dirname(__DIR__) . '/app/helpers.php';
bootstrap_app();
$phone = '+91-9310083800';
Db::query(
    "INSERT INTO settings (setting_key, setting_value) VALUES ('support_phone', ?)
     ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)",
    [$phone]
);
$row = Db::fetch("SELECT setting_value FROM settings WHERE setting_key = 'support_phone'");
echo ($row['setting_value'] ?? 'missing') . PHP_EOL;
