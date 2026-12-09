<?php
declare(strict_types=1);
if (is_file(__DIR__ . '/storage/installed.lock')) {
    header('Location: public/index.php');
} else {
    header('Location: install.php');
}
exit;
