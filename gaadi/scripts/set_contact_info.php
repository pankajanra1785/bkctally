<?php
require dirname(__DIR__) . '/app/helpers.php';
bootstrap_app();

$pairs = [
    'support_phone' => '+91-9310083800',
    'support_email' => 'auction@gaadiexperts.com',
    'support_address' => 'Unit no.373, 3rd floor, Aggarwal Cyber Plaza 2, Netaji Subhash Place, Pitampura, New Delhi-110034',
];
foreach ($pairs as $k => $v) {
    Db::query(
        'INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)
         ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)',
        [$k, $v]
    );
    echo $k . '=' . $v . PHP_EOL;
}
