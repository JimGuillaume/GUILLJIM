<?php

declare(strict_types=1);

namespace App\Model;

use App\Core\Database;
use PDO;

class Projet
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance();
    }

    public function all(): array
    {
        return $this->pdo->query('SELECT * FROM `Projet` ORDER BY Ident')->fetchAll();
    }

    public function count(): int
    {
        return (int) $this->pdo->query('SELECT COUNT(*) FROM `Projet`')->fetchColumn();
    }

    public function find(int $id): array|false
    {
        $stmt = $this->pdo->prepare('SELECT * FROM `Projet` WHERE Pk = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create(array $data): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO `Projet` (Ident, Descr, Dstart, DClotEst, Budget)
             VALUES (:ident, :descr, :dstart, :dclot_est, :budget)'
        );
        $stmt->execute([
            'ident'     => $data['ident'],
            'descr'     => $data['descr'] ?: null,
            'dstart'    => $data['dstart'] ?: null,
            'dclot_est' => $data['dclot_est'] ?: null,
            'budget'    => $data['budget'] !== '' ? $data['budget'] : null,
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $stmt = $this->pdo->prepare(
            'UPDATE `Projet`
             SET Ident = :ident, Descr = :descr, Dstart = :dstart,
                 DClotEst = :dclot_est, Budget = :budget
             WHERE Pk = :pk'
        );
        $stmt->execute([
            'ident'     => $data['ident'],
            'descr'     => $data['descr'] ?: null,
            'dstart'    => $data['dstart'] ?: null,
            'dclot_est' => $data['dclot_est'] ?: null,
            'budget'    => $data['budget'] !== '' ? $data['budget'] : null,
            'pk'        => $id,
        ]);
    }

    //Vrai si aucun ticket ne référence ce projet
    public function canDelete(int $id): bool
    {
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM `Job` WHERE Fk_Projet = ?');
        $stmt->execute([$id]);
        return (int) $stmt->fetchColumn() === 0;
    }

    public function delete(int $id): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM `Projet` WHERE Pk = ?');
        $stmt->execute([$id]);
    }
}
