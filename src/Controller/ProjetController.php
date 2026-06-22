<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\AbstractController;
use App\Core\Flash;
use App\Model\Job;
use App\Model\Projet;

class ProjetController extends AbstractController
{
    public function index(): void
    {
        $this->render('projet/list.html.twig', [
            'title'   => 'Projets',
            'projets' => (new Projet())->all(),
        ]);
    }

    public function show(array $params = []): void
    {
        $id   = (int) $params['id'];
        $item = (new Projet())->find($id);
        $this->render('projet/show.html.twig', [
            'title'   => $item['Ident'],
            'projet'  => $item,
            'jobs'    => (new Job())->byProjet($id),
            'statuts' => Job::STATUTS,
            'prios'   => Job::PRIORITES,
        ]);
    }

    public function create(): void
    {
        $this->render('projet/form.html.twig', ['title' => 'Nouveau projet']);
    }

    public function store(): void
    {
        ['errors' => $errors, 'data' => $data] = $this->validate();

        if ($errors) {
            $this->render('projet/form.html.twig', ['title' => 'Nouveau projet', 'errors' => $errors, 'item' => $data]);
            return;
        }

        (new Projet())->create($data);
        $this->redirect('/projets');
    }

    public function edit(array $params = []): void
    {
        $id   = (int) $params['id'];
        $item = (new Projet())->find($id);
        $this->render('projet/form.html.twig', [
            'title'   => 'Modifier le projet',
            'item'    => $item,
            'jobs'    => (new Job())->byProjet($id),
            'statuts' => Job::STATUTS,
            'prios'   => Job::PRIORITES,
        ]);
    }

    public function update(array $params = []): void
    {
        $id = (int) $params['id'];
        ['errors' => $errors, 'data' => $data] = $this->validate();

        if ($errors) {
            $item = (new Projet())->find($id);
            $this->render('projet/form.html.twig', [
                'title'   => 'Modifier le projet',
                'errors'  => $errors,
                'item'    => array_merge($item, $data),
                'jobs'    => (new Job())->byProjet($id),
                'statuts' => Job::STATUTS,
                'prios'   => Job::PRIORITES,
            ]);
            return;
        }

        (new Projet())->update($id, $data);
        $this->redirect('/projets');
    }

    public function delete(array $params = []): void
    {
        $id  = (int) $params['id'];
        $mdl = new Projet();

        if (!$mdl->canDelete($id)) {
            Flash::set('error', 'Impossible de supprimer : ce projet est lié à un ticket.');
            $this->redirect('/projets');
            return;
        }

        $mdl->delete($id);
        Flash::set('success', 'Projet supprimé.');
        $this->redirect('/projets');
    }

    private function validate(): array
    {
        $data = [
            'ident'     => trim($_POST['ident']     ?? ''),
            'descr'     => trim($_POST['descr']     ?? ''),
            'dstart'    => $_POST['dstart']         ?? '',
            'dclot_est' => $_POST['dclot_est']      ?? '',
            'budget'    => $_POST['budget']         ?? '',
        ];
        $errors = [];
        if ($data['ident'] === '')     $errors[] = "L'identifiant est obligatoire.";
        if ($data['dstart'] === '')    $errors[] = "La date de début est obligatoire.";
        if ($data['dclot_est'] === '') $errors[] = "La date de clôture estimée est obligatoire.";
        if ($data['dstart'] && $data['dclot_est'] && $data['dstart'] > $data['dclot_est'])
            $errors[] = "La date de début ne peut pas être après la date de clôture estimée.";

        return ['errors' => $errors, 'data' => $data];
    }
}
