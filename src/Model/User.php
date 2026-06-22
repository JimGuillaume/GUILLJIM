<?php

declare(strict_types=1);

namespace App\Model;

use App\Core\Database;
use PDO;

class User
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance();
    }

    public function find(int $id): array|false
    {
        $stmt = $this->pdo->prepare('SELECT * FROM `User` WHERE Pk = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // Met à jour uniquement le mot de passe (haché).
    public function updatePassword(int $id, string $newPassword): void
    {
        $hash = password_hash($newPassword, PASSWORD_BCRYPT);
        $stmt = $this->pdo->prepare('UPDATE `User` SET Pswd = ? WHERE Pk = ?');
        $stmt->execute([$hash, $id]);
    }

    public static function hasAdmin(): bool
    {
        $stmt = Database::getInstance()->query('SELECT COUNT(*) FROM `User` WHERE Statut = 1 AND Actif = 1');
        return (int) $stmt->fetchColumn() > 0;
    }

    public static function createAdmin(string $login, string $password): void
    {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        Database::getInstance()
            ->prepare('INSERT INTO `User` (Login, Pswd, Statut, Actif) VALUES (?, ?, 1, 1)')
            ->execute([$login, $hash]);
    }
}
