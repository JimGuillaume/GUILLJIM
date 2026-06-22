<?php

// Utilisation de l'ia pour la génération du seed de data pour le test
// J'ai fourni au script le fichier schema.sql pour qu'il ait ma structure de DB
// Il a généré des données pour toutes les tables, ce qui me permet de tester en version dev,
// Pour mettre en prod, il suffit de ne pas lancer le seed.php et la db reste vide & prête à recevoir les données réelles

declare(strict_types=1);

require_once dirname(__DIR__) . '/vendor/autoload.php';

use App\Core\Database;

$pdo = Database::getInstance();

// ── Fonctions ──────────────────────────────────────────────────
$pdo->exec('DELETE FROM `Job_Tech`');
$pdo->exec('DELETE FROM `Tech_Fonction`');
$pdo->exec('DELETE FROM `Job`');
$pdo->exec('DELETE FROM `Tech`');
$pdo->exec('DELETE FROM `Fonctions`');
$pdo->exec('DELETE FROM `Projet`');
$pdo->exec('DELETE FROM `User`');

$fonctions = [
    ['Support Technique',      1],
    ['Développeur Web',        2],
    ['Administrateur Système', 3],
    ['DBA',                    3],
    ['Chef de Projet',         4],
];

$stmtF = $pdo->prepare('INSERT INTO `Fonctions` (Descr, Niveau) VALUES (?, ?)');
foreach ($fonctions as $f) {
    $stmtF->execute($f);
}

// ── Récupère les Pk des fonctions par nom ──────────────────────
$fPk = [];
foreach ($pdo->query('SELECT Pk, Descr FROM `Fonctions`')->fetchAll() as $row) {
    $fPk[$row['Descr']] = $row['Pk'];
}

// ── Techniciens ────────────────────────────────────────────────
$techs = [
    ['Dupont',    'Alice',    'alice.dupont@example.com',   1, ['Développeur Web']],
    ['Martin',    'Bob',      'bob.martin@example.com',     1, ['Développeur Web', 'Support Technique']],
    ['Bernard',   'Claire',   'claire.bernard@example.com', 1, ['Administrateur Système']],
    ['Leroy',     'David',    'david.leroy@example.com',    1, ['DBA', 'Administrateur Système']],
    ['Petit',     'Emma',     'emma.petit@example.com',     1, ['Support Technique']],
    ['Moreau',    'François', 'francois.moreau@example.com',1, ['Chef de Projet']],
];

$stmtT  = $pdo->prepare('INSERT INTO `Tech` (Nom, Pren, Email, Actif) VALUES (?, ?, ?, ?)');
$stmtTF = $pdo->prepare('INSERT INTO `Tech_Fonction` (Fk_Tech, Fk_Fonction) VALUES (?, ?)');
foreach ($techs as [$nom, $pren, $email, $actif, $fonctions]) {
    $stmtT->execute([$nom, $pren, $email, $actif]);
    $techId = (int) $pdo->lastInsertId();
    foreach ($fonctions as $f) {
        $stmtTF->execute([$techId, $fPk[$f]]);
    }
}

// ── Récupère les Pk des techs par nom ─────────────────────────
$tPk = [];
foreach ($pdo->query('SELECT Pk, Nom FROM `Tech`')->fetchAll() as $row) {
    $tPk[$row['Nom']] = $row['Pk'];
}

// ── Projets ────────────────────────────────────────────────────
$projets = [
    ['INTRANET-2026',  'Refonte complète de l\'intranet de l\'entreprise', '2026-01-10', '2026-06-30', 15000.00],
    ['CRM-MIGRATION',  'Migration du CRM vers la nouvelle plateforme',      '2026-02-01', '2026-07-15', 22500.00],
    ['BACKUP-SYS',     'Mise en place d\'un système de sauvegarde automatisé', '2026-03-01', '2026-05-31', 8000.00],
    ['PORTAIL-CLIENT', 'Développement du portail client en ligne',          '2026-04-01', '2026-09-01', 30000.00],
];

$stmtP = $pdo->prepare(
    'INSERT INTO `Projet` (Ident, Descr, Dstart, DClotEst, Budget) VALUES (?, ?, ?, ?, ?)'
);
foreach ($projets as $p) {
    $stmtP->execute($p);
}

// ── Récupère les Pk des projets par identifiant ────────────────
$pPk = [];
foreach ($pdo->query('SELECT Pk, Ident FROM `Projet`')->fetchAll() as $row) {
    $pPk[$row['Ident']] = $row['Pk'];
}

// ── Jobs / Tickets ─────────────────────────────────────────────
// Statut : 0=Ouvert  1=En cours  2=Clôturé
// Prior  : 1=Haute   2=Normale   3=Basse
$jobs = [
    [$pPk['INTRANET-2026'],  $tPk['Dupont'],  null, 'Maquettes UI homepage',           'Créer les maquettes Figma de la page d\'accueil', 2, 1, '2026-01-15', '2026-02-01', null],
    [$pPk['INTRANET-2026'],  $tPk['Martin'],  null, 'Intégration HTML/CSS',            'Intégrer les maquettes validées',                 1, 2, '2026-02-05', '2026-03-15', null],
    [$pPk['CRM-MIGRATION'],  $tPk['Leroy'],   null, 'Analyse des données existantes',  'Cartographier les données à migrer',              2, 1, '2026-02-01', '2026-02-28', null],
    [$pPk['CRM-MIGRATION'],  $tPk['Bernard'], null, 'Configuration serveur cible',     'Installer et configurer le nouveau serveur',      1, 2, '2026-03-01', '2026-03-31', null],
    [$pPk['BACKUP-SYS'],     $tPk['Bernard'], null, 'Script de sauvegarde nightly',    'Développer le script bash de sauvegarde',         0, 1, '2026-03-05', '2026-04-01', null],
    [$pPk['BACKUP-SYS'],     $tPk['Leroy'],   null, 'Mise en place monitoring',        'Configurer les alertes en cas d\'échec backup',   0, 2, '2026-04-01', '2026-05-01', null],
    [$pPk['PORTAIL-CLIENT'], $tPk['Dupont'],  null, 'Authentification OAuth2',         'Implémenter la connexion via OAuth2',             0, 1, '2026-04-05', '2026-05-15', null],
    [$pPk['PORTAIL-CLIENT'], $tPk['Petit'],   null, 'Support déploiement recette',     'Assister l\'équipe lors du déploiement en recette', 0, 3, '2026-05-01', '2026-05-10', null],
];

$stmtJ  = $pdo->prepare(
    'INSERT INTO `Job` (Fk_Projet, Parent, Titre, Descr, Statut, Prior, Dstart, Dech, Dclot)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
);
$stmtJT = $pdo->prepare('INSERT INTO `Job_Tech` (Fk_Job, Fk_Tech) VALUES (?, ?)');
foreach ($jobs as $j) {
    $techPk = $j[1];
    $row    = [$j[0], $j[2], $j[3], $j[4], $j[5], $j[6], $j[7], $j[8], $j[9]];
    $stmtJ->execute($row);
    if ($techPk !== null) {
        $stmtJT->execute([(int) $pdo->lastInsertId(), $techPk]);
    }
}

