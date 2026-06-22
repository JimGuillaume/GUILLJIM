<?php

declare(strict_types=1);

namespace App\Model;

use App\Core\Database;
use PDO;

class Job
{
    private PDO $pdo;

    public const STATUTS   = [0 => 'Ouvert', 1 => 'En cours', 2 => 'Clôturé'];
    public const PRIORITES = [1 => 'Haute',  2 => 'Normale',  3 => 'Basse'];

    public function __construct()
    {
        $this->pdo = Database::getInstance();
    }

    public function all(): array
    {
        return $this->pdo->query(
            'SELECT j.*, p.Ident AS ProjetIdent,
                    GROUP_CONCAT(CONCAT(t.Pren, \' \', t.Nom) ORDER BY t.Nom SEPARATOR \', \') AS TechsNoms
             FROM `Job` j
             LEFT JOIN `Projet`   p  ON p.Pk  = j.Fk_Projet
             LEFT JOIN `Job_Tech` jt ON jt.Fk_Job  = j.Pk
             LEFT JOIN `Tech`     t  ON t.Pk  = jt.Fk_Tech
             GROUP BY j.Pk
             ORDER BY j.Prior, j.Pk'
        )->fetchAll();
    }

    public function count(): int
    {
        return (int) $this->pdo->query(
            "SELECT COUNT(*) FROM `Job` WHERE Statut != 2"
        )->fetchColumn();
    }

    public function find(int $id): array|false
    {
        $stmt = $this->pdo->prepare(
            'SELECT j.*, p.Ident AS ProjetIdent,
                    GROUP_CONCAT(CONCAT(t.Pren, \' \', t.Nom) ORDER BY t.Nom SEPARATOR \', \') AS TechsNoms
             FROM `Job` j
             LEFT JOIN `Projet`   p  ON p.Pk       = j.Fk_Projet
             LEFT JOIN `Job_Tech` jt ON jt.Fk_Job  = j.Pk
             LEFT JOIN `Tech`     t  ON t.Pk        = jt.Fk_Tech
             WHERE j.Pk = ?
             GROUP BY j.Pk'
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        if ($row) {
            $row['techIds'] = $this->techIds($id);
        }
        return $row;
    }

    public function byProjet(int $projetId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT j.*,
                    GROUP_CONCAT(CONCAT(t.Pren, \' \', t.Nom) ORDER BY t.Nom SEPARATOR \', \') AS TechsNoms
             FROM `Job` j
             LEFT JOIN `Job_Tech` jt ON jt.Fk_Job = j.Pk
             LEFT JOIN `Tech`     t  ON t.Pk       = jt.Fk_Tech
             WHERE j.Fk_Projet = ?
             GROUP BY j.Pk
             ORDER BY j.Prior, j.Pk'
        );
        $stmt->execute([$projetId]);
        return $stmt->fetchAll();
    }

    public function byTech(int $techId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT j.*, p.Ident AS ProjetIdent
             FROM `Job` j
             JOIN  `Job_Tech` jt ON jt.Fk_Job  = j.Pk
             LEFT JOIN `Projet` p ON p.Pk       = j.Fk_Projet
             WHERE jt.Fk_Tech = ?
             ORDER BY j.Prior, j.Pk'
        );
        $stmt->execute([$techId]);
        return $stmt->fetchAll();
    }

    public function create(array $data): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO `Job`
                (Fk_Projet, Parent, Titre, Descr, Statut, Prior, Dstart, Dech, Dclot)
             VALUES
                (:fk_projet, :parent, :titre, :descr, :statut, :prior, :dstart, :dech, :dclot)'
        );
        $stmt->execute($this->bind($data));
        $id = (int) $this->pdo->lastInsertId();
        $this->syncTechs($id, $data['fk_techs'] ?? []);
        return $id;
    }

    public function update(int $id, array $data): void
    {
        $params       = $this->bind($data);
        $params['pk'] = $id;
        $stmt = $this->pdo->prepare(
            'UPDATE `Job`
             SET Fk_Projet = :fk_projet, Parent = :parent,
                 Titre = :titre, Descr = :descr, Statut = :statut, Prior = :prior,
                 Dstart = :dstart, Dech = :dech, Dclot = :dclot
             WHERE Pk = :pk'
        );
        $stmt->execute($params);
        $this->syncTechs($id, $data['fk_techs'] ?? []);
    }

    public function canDelete(int $id): bool
    {
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM `Job` WHERE Parent = ?');
        $stmt->execute([$id]);
        return (int) $stmt->fetchColumn() === 0;
    }

    public function delete(int $id): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM `Job` WHERE Pk = ?');
        $stmt->execute([$id]);
    }

    private function techIds(int $jobId): array
    {
        $stmt = $this->pdo->prepare('SELECT Fk_Tech FROM `Job_Tech` WHERE Fk_Job = ?');
        $stmt->execute([$jobId]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    private function syncTechs(int $jobId, array $ids): void
    {
        $this->pdo->prepare('DELETE FROM `Job_Tech` WHERE Fk_Job = ?')->execute([$jobId]);
        if (!$ids) {
            return;
        }
        $stmt = $this->pdo->prepare('INSERT INTO `Job_Tech` (Fk_Job, Fk_Tech) VALUES (?, ?)');
        foreach (array_filter(array_map('intval', $ids)) as $tid) {
            $stmt->execute([$jobId, $tid]);
        }
    }

    private function bind(array $data): array
    {
        return [
            'fk_projet' => $data['fk_projet'] ?: null,
            'parent'    => $data['parent']    ?: null,
            'titre'     => $data['titre'],
            'descr'     => $data['descr']  ?: null,
            'statut'    => (int) ($data['statut'] ?? 0),
            'prior'     => (int) ($data['prior']  ?? 2),
            'dstart'    => $data['dstart'] ?: null,
            'dech'      => $data['dech']   ?: null,
            'dclot'     => $data['dclot']  ?: null,
        ];
    }
}
