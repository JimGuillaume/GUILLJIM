<?php

declare(strict_types=1);

namespace App\Model;

use App\Core\Database;
use PDO;

class Tech
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance();
    }

    public function all(): array
    {
        $techs = $this->pdo->query(
            'SELECT * FROM `Tech` ORDER BY Nom, Pren'
        )->fetchAll();

        // récupérer les fonctions de chaque technicien
        foreach ($techs as &$tech) {
            $stmt = $this->pdo->prepare(
                'SELECT f.Descr FROM `Fonctions` f
                 JOIN `Tech_Fonction` tf ON tf.Fk_Fonction = f.Pk
                 WHERE tf.Fk_Tech = ?
                 ORDER BY f.Descr'
            );
            $stmt->execute([$tech['Pk']]);
            $fonctions = $stmt->fetchAll(PDO::FETCH_COLUMN);
            $tech['FonctionsDescr'] = implode(', ', $fonctions);
        }

        return $techs;
    }

    public function count(): int
    {
        return (int) $this->pdo->query('SELECT COUNT(*) FROM `Tech` WHERE Actif = 1')->fetchColumn();
    }

    public function find(int $id): array|false
    {
        $stmt = $this->pdo->prepare('SELECT * FROM `Tech` WHERE Pk = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();

        if ($row) {
            // récupérer les fonctions du technicien
            $stmt2 = $this->pdo->prepare(
                'SELECT f.Descr FROM `Fonctions` f
                 JOIN `Tech_Fonction` tf ON tf.Fk_Fonction = f.Pk
                 WHERE tf.Fk_Tech = ?
                 ORDER BY f.Descr'
            );
            $stmt2->execute([$id]);
            $fonctions = $stmt2->fetchAll(PDO::FETCH_COLUMN);
            $row['FonctionsDescr'] = implode(', ', $fonctions);
            $row['fonctionIds'] = $this->fonctionIds($id);
        }
        return $row;
    }

    public function create(array $data): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO `Tech` (Nom, Pren, Email, Actif) VALUES (:nom, :pren, :email, :actif)'
        );
        $stmt->execute([
            'nom'   => $data['nom'],
            'pren'  => $data['pren'],
            'email' => $data['email'],
            'actif' => (int) ($data['actif'] ?? 1),
        ]);
        $id = (int) $this->pdo->lastInsertId();
        $this->syncFonctions($id, $data['fk_fonctions'] ?? []);
        return $id;
    }

    public function update(int $id, array $data): void
    {
        $stmt = $this->pdo->prepare(
            'UPDATE `Tech` SET Nom = :nom, Pren = :pren, Email = :email, Actif = :actif WHERE Pk = :pk'
        );
        $stmt->execute([
            'nom'   => $data['nom'],
            'pren'  => $data['pren'],
            'email' => $data['email'],
            'actif' => (int) ($data['actif'] ?? 1),
            'pk'    => $id,
        ]);
        $this->syncFonctions($id, $data['fk_fonctions'] ?? []);
    }

    public function canDelete(int $id): bool
    {
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM `Job_Tech` WHERE Fk_Tech = ?');
        $stmt->execute([$id]);
        return (int) $stmt->fetchColumn() === 0;
    }

    public function delete(int $id): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM `Tech` WHERE Pk = ?');
        $stmt->execute([$id]);
    }

    private function fonctionIds(int $techId): array
    {
        $stmt = $this->pdo->prepare('SELECT Fk_Fonction FROM `Tech_Fonction` WHERE Fk_Tech = ?');
        $stmt->execute([$techId]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    private function syncFonctions(int $techId, array $ids): void
    {
        $this->pdo->prepare('DELETE FROM `Tech_Fonction` WHERE Fk_Tech = ?')->execute([$techId]);
        if (!$ids) {
            return;
        }
        $stmt = $this->pdo->prepare('INSERT INTO `Tech_Fonction` (Fk_Tech, Fk_Fonction) VALUES (?, ?)');
        foreach (array_filter(array_map('intval', $ids)) as $fid) {
            $stmt->execute([$techId, $fid]);
        }
    }
}
