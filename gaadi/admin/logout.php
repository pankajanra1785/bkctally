<?php
declare(strict_types=1);
require_once __DIR__ . '/bootstrap.php';
Auth::logoutAdmin();
redirect('login.php');
