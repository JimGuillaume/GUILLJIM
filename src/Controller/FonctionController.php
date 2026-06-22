<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\AbstractController;
use App\Core\Flash;
use App\Model\Fonction;

class FonctionController extends AbstractController
{
    public function index(): void
    {
        $this->render('fonction/list.html.twig', [
            'title'     => 'Fonctions',
            'fonctions' => (new Fonction())->all(),
        ]);
    }

    public function create(): void
    {
        $this->render('fonction/form.html.twig', ['title' => 'Nouvelle fonction']);
    }

    public function store(): void
    {
        $descr  = trim($_POST['descr']  ?? '');
        $niveau = (int) ($_POST['niveau'] ?? 1);
        $errors = [];

        if ($descr === '') $errors[] = 'La description est obligatoire.';

        if ($errors) {
            $this->render('fonction/form.html.twig', ['title' => 'Nouvelle fonction', 'errors' => $errors, 'item' => $_POST]);
            return;
        }

        (new Fonction())->create($descr, $niveau);
        $this->redirect('/fonctions');
    }

    public function edit(array $params = []): void
    {
        $item = (new Fonction())->find((int) $params['id']);
        $this->render('fonction/form.html.twig', ['title' => 'Modifier la fonction', 'item' => $item]);
    }

    public function update(array $params = []): void
    {
        $id     = (int) $params['id'];
        $descr  = trim($_POST['descr']  ?? '');
        $niveau = (int) ($_POST['niveau'] ?? 1);
        $errors = [];

        if ($descr === '') $errors[] = 'La description est obligatoire.';

        if ($errors) {
            $item = (new Fonction())->find($id);
            $this->render('fonction/form.html.twig', ['title' => 'Modifier la fonction', 'errors' => $errors, 'item' => array_merge($item, $_POST)]);
            return;
        }

        (new Fonction())->update($id, $descr, $niveau);
        $this->redirect('/fonctions');
    }

    public function delete(array $params = []): void
    {
        $id  = (int) $params['id'];
        $mdl = new Fonction();

        if (!$mdl->canDelete($id)) {
            Flash::set('error', 'Impossible de supprimer : cette fonction est liée à un technicien.');
            $this->redirect('/fonctions');
            return;
        }

        $mdl->delete($id);
        Flash::set('success', 'Fonction supprimée.');
        $this->redirect('/fonctions');
    }
}
