<?php

declare(strict_types=1);

namespace App\Model;

use App\Core\Database;
use PDO;

class Fonction
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance();
    }

    public function all(): array
    {
        return $this->pdo->query('SELECT * FROM `Fonctions` ORDER BY Descr')->fetchAll();
    }

    public function find(int $id): array|false
    {
        $stmt = $this->pdo->prepare('SELECT * FROM `Fonctions` WHERE Pk = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create(string $descr, int $niveau): int
    {
        $stmt = $this->pdo->prepare('INSERT INTO `Fonctions` (Descr, Niveau) VALUES (?, ?)');
        $stmt->execute([$descr, $niveau]);
        return (int) $this->pdo->lastInsertId();
    }

    public function update(int $id, string $descr, int $niveau): void
    {
        $stmt = $this->pdo->prepare('UPDATE `Fonctions` SET Descr = ?, Niveau = ? WHERE Pk = ?');
        $stmt->execute([$descr, $niveau, $id]);
    }

    // Vrai si aucun technicien ne référence cette fonction.
    public function canDelete(int $id): bool
    {
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM `Tech_Fonction` WHERE Fk_Fonction = ?');
        $stmt->execute([$id]);
        return (int) $stmt->fetchColumn() === 0;
    }

    public function delete(int $id): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM `Fonctions` WHERE Pk = ?');
        $stmt->execute([$id]);
    }
}
