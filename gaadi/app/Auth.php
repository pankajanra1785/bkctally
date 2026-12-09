<?php
declare(strict_types=1);

require_once __DIR__ . '/Db.php';

class Auth
{
    public static function startSession(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
    }

    public static function attemptAdmin(string $email, string $password): bool
    {
        $user = Db::fetch('SELECT * FROM users WHERE email = ? AND is_active = 1 LIMIT 1', [$email]);
        if (!$user || !password_verify($password, $user['password'])) {
            return false;
        }
        self::startSession();
        $_SESSION['admin'] = [
            'id' => (int) $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'],
        ];
        return true;
    }

    public static function attemptBuyer(string $login, string $password): bool
    {
        $p = Db::fetch(
            'SELECT * FROM participants WHERE (registered_mobile = ? OR email = ? OR user_id_code = ?) AND is_locked = 0 LIMIT 1',
            [$login, $login, $login]
        );
        if (!$p || empty($p['password']) || !password_verify($password, $p['password'])) {
            return false;
        }
        self::startSession();
        $_SESSION['buyer'] = [
            'id' => (int) $p['id'],
            'name' => $p['visible_name'] ?: $p['participant_name'],
            'email' => $p['email'],
            'mobile' => $p['registered_mobile'],
        ];
        return true;
    }

    public static function admin(): ?array
    {
        self::startSession();
        return $_SESSION['admin'] ?? null;
    }

    public static function buyer(): ?array
    {
        self::startSession();
        return $_SESSION['buyer'] ?? null;
    }

    public static function requireAdmin(): array
    {
        $a = self::admin();
        if (!$a) {
            header('Location: login.php');
            exit;
        }
        return $a;
    }

    public static function requireBuyer(): array
    {
        $b = self::buyer();
        if (!$b) {
            header('Location: index.php?page=login');
            exit;
        }
        return $b;
    }

    public static function logoutAdmin(): void
    {
        self::startSession();
        unset($_SESSION['admin']);
    }

    public static function logoutBuyer(): void
    {
        self::startSession();
        unset($_SESSION['buyer']);
    }

    public static function can(string $permission): bool
    {
        $a = self::admin();
        if (!$a) {
            return false;
        }
        if (in_array($a['role'], ['super_admin', 'admin'], true)) {
            return true;
        }
        $map = [
            'qc' => ['post_auction', 'vehicles', 'auctions_view'],
            'kam' => ['participants', 'vehicles', 'auctions_view', 'post_auction'],
            'bd' => ['vehicles', 'auctions', 'auctions_view'],
            'tl' => ['auctions', 'vehicles', 'auctions_view'],
            'staff' => ['auctions_view', 'vehicles'],
        ];
        return in_array($permission, $map[$a['role']] ?? [], true);
    }
}
