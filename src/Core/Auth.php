<?php

declare(strict_types=1);

namespace App\Core;

class Auth
{
    private static bool $started = false;

    public static function start(): void
    {
        if (!self::$started) {
            session_start();
            self::$started = true;
        }
    }

    public static function check(): bool
    {
        self::start();
        return isset($_SESSION['user_id']);
    }

    public static function attempt(string $login, string $password): bool
    {
        self::start();
        $pdo  = Database::getInstance();
        $stmt = $pdo->prepare('SELECT Pk, Pswd FROM `User` WHERE Login = ? AND Actif = 1 LIMIT 1');
        $stmt->execute([$login]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['Pswd'])) {
            $_SESSION['user_id']    = $user['Pk'];
            $_SESSION['user_login'] = $login;
            return true;
        }

        return false;
    }

    public static function logout(): void
    {
        self::start();
        $_SESSION = [];
        session_destroy();
    }

    public static function userId(): ?int
    {
        self::start();
        return isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;
    }

    public static function userLogin(): string
    {
        self::start();
        return $_SESSION['user_login'] ?? '';
    }
}
