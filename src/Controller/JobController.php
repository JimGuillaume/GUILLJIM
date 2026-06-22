<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\AbstractController;
use App\Core\Flash;
use App\Model\Job;
use App\Model\Projet;
use App\Model\Tech;

class JobController extends AbstractController
{
    public function index(): void
    {
        $this->render('job/list.html.twig', [
            'title'   => 'Tickets',
            'jobs'    => (new Job())->all(),
            'statuts' => Job::STATUTS,
            'prios'   => Job::PRIORITES,
        ]);
    }

    public function create(): void
    {
        $backProjet = (int) ($_GET['fk_projet'] ?? 0) ?: null;
        $this->render('job/form.html.twig', [
            'title'       => 'Nouveau ticket',
            'item'        => ['fk_projet' => $backProjet],
            'back_projet' => $backProjet,
            'projets'     => (new Projet())->all(),
            'techs'       => (new Tech())->all(),
            'statuts'     => Job::STATUTS,
            'prios'       => Job::PRIORITES,
        ]);
    }

    public function store(): void
    {
        ['errors' => $errors, 'data' => $data] = $this->validate();
        $backProjet = (int) ($_POST['back_projet'] ?? 0) ?: null;

        if ($errors) {
            $this->render('job/form.html.twig', [
                'title'       => 'Nouveau ticket',
                'errors'      => $errors,
                'item'        => $data,
                'back_projet' => $backProjet,
                'projets'     => (new Projet())->all(),
                'techs'       => (new Tech())->all(),
                'statuts'     => Job::STATUTS,
                'prios'       => Job::PRIORITES,
            ]);
            return;
        }

        (new Job())->create($data);
        $this->redirect($backProjet ? '/projets/edit/' . $backProjet : '/jobs');
    }

    public function edit(array $params = []): void
    {
        $item = (new Job())->find((int) $params['id']);
        $this->render('job/form.html.twig', [
            'title'   => 'Modifier le ticket',
            'item'    => $item,
            'projets' => (new Projet())->all(),
            'techs'   => (new Tech())->all(),
            'statuts' => Job::STATUTS,
            'prios'   => Job::PRIORITES,
        ]);
    }

    public function update(array $params = []): void
    {
        $id = (int) $params['id'];
        ['errors' => $errors, 'data' => $data] = $this->validate();

        if ($errors) {
            $item = (new Job())->find($id);
            $this->render('job/form.html.twig', ['title' => 'Modifier le ticket', 'errors' => $errors, 'item' => array_merge($item, $data), 'projets' => (new Projet())->all(), 'techs' => (new Tech())->all(), 'statuts' => Job::STATUTS, 'prios' => Job::PRIORITES]);
            return;
        }

        (new Job())->update($id, $data);
        $this->redirect('/jobs');
    }

    public function delete(array $params = []): void
    {
        $id  = (int) $params['id'];
        $mdl = new Job();

        if (!$mdl->canDelete($id)) {
            Flash::set('error', 'Impossible de supprimer : ce ticket possède des sous-tickets.');
            $this->redirect('/jobs');
            return;
        }

        $mdl->delete($id);
        Flash::set('success', 'Ticket supprimé.');
        $this->redirect('/jobs');
    }

    private function validate(): array
    {
        $data = [
            'titre'     => trim($_POST['titre']  ?? ''),
            'descr'     => trim($_POST['descr']  ?? ''),
            'fk_projet' => $_POST['fk_projet']   ?? '',
            'fk_techs'  => array_map('intval', $_POST['fk_techs'] ?? []),
            'parent'    => $_POST['parent']       ?? '',
            'statut'    => $_POST['statut']       ?? '0',
            'prior'     => $_POST['prior']        ?? '2',
            'dstart'    => $_POST['dstart']       ?? '',
            'dech'      => $_POST['dech']         ?? '',
            'dclot'     => $_POST['dclot']        ?? '',
        ];
        $errors = [];
        if ($data['titre'] === '')  $errors[] = 'Le titre est obligatoire.';
        if ($data['dstart'] === '') $errors[] = 'La date de début est obligatoire.';
        if ($data['dech'] === '')   $errors[] = "L'échéance est obligatoire.";
        if ($data['dstart'] && $data['dech'] && $data['dstart'] > $data['dech'])
            $errors[] = "La date de début ne peut pas être après l'échéance.";
        if ($data['dstart'] && $data['dclot'] && $data['dstart'] > $data['dclot'])
            $errors[] = "La date de début ne peut pas être après la date de clôture.";

        return ['errors' => $errors, 'data' => $data];
    }
}
