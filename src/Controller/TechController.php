<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\AbstractController;
use App\Core\Flash;
use App\Model\Job;
use App\Model\Tech;
use App\Model\Fonction;

class TechController extends AbstractController
{
    public function index(): void
    {
        $this->render('tech/list.html.twig', [
            'title' => 'Techniciens',
            'techs' => (new Tech())->all(),
        ]);
    }

    public function show(array $params = []): void
    {
        $id   = (int) $params['id'];
        $item = (new Tech())->find($id);
        $this->render('tech/show.html.twig', [
            'title'  => $item['Pren'] . ' ' . $item['Nom'],
            'tech'   => $item,
            'jobs'   => (new Job())->byTech($id),
            'statuts' => Job::STATUTS,
            'prios'   => Job::PRIORITES,
        ]);
    }

    public function create(): void
    {
        $this->render('tech/form.html.twig', [
            'title'     => 'Nouveau technicien',
            'fonctions' => (new Fonction())->all(),
        ]);
    }

    public function store(): void
    {
        ['errors' => $errors, 'data' => $data] = $this->validate();

        if ($errors) {
            $this->render('tech/form.html.twig', ['title' => 'Nouveau technicien', 'errors' => $errors, 'item' => $data, 'fonctions' => (new Fonction())->all()]);
            return;
        }

        (new Tech())->create($data);
        $this->redirect('/tech');
    }

    public function edit(array $params = []): void
    {
        $item = (new Tech())->find((int) $params['id']);
        $this->render('tech/form.html.twig', [
            'title'     => 'Modifier le technicien',
            'item'      => $item,
            'fonctions' => (new Fonction())->all(),
        ]);
    }

    public function update(array $params = []): void
    {
        $id = (int) $params['id'];
        ['errors' => $errors, 'data' => $data] = $this->validate();

        if ($errors) {
            $item = (new Tech())->find($id);
            $this->render('tech/form.html.twig', ['title' => 'Modifier le technicien', 'errors' => $errors, 'item' => array_merge($item, $data), 'fonctions' => (new Fonction())->all()]);
            return;
        }

        (new Tech())->update($id, $data);
        $this->redirect('/tech');
    }

    public function delete(array $params = []): void
    {
        $id  = (int) $params['id'];
        $mdl = new Tech();

        if (!$mdl->canDelete($id)) {
            Flash::set('error', 'Impossible de supprimer : ce technicien est affecté à un ticket.');
            $this->redirect('/tech');
            return;
        }

        $mdl->delete($id);
        Flash::set('success', 'Technicien supprimé.');
        $this->redirect('/tech');
    }

    private function validate(): array
    {
        $data = [
            'nom'          => trim($_POST['nom']   ?? ''),
            'pren'         => trim($_POST['pren']  ?? ''),
            'email'        => trim($_POST['email'] ?? ''),
            'fk_fonctions' => array_map('intval', $_POST['fk_fonctions'] ?? []),
            'actif'        => isset($_POST['actif']) ? 1 : 0,
        ];
        $errors = [];
        if ($data['nom']  === '') $errors[] = 'Le nom est obligatoire.';
        if ($data['pren'] === '') $errors[] = 'Le prénom est obligatoire.';
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Email invalide.';

        return ['errors' => $errors, 'data' => $data];
    }
}
