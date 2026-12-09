<?php
require dirname(__DIR__) . '/app/helpers.php';
bootstrap_app();
Db::query("UPDATE settings SET setting_value = ? WHERE setting_key = 'site_name'", ['Gaadi Experts']);
$row = Db::fetch("SELECT setting_value FROM settings WHERE setting_key = 'site_name'");
echo ($row['setting_value'] ?? 'missing') . PHP_EOL;
