<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\AbstractController;
use App\Core\Auth;
use App\Model\User;

class UserController extends AbstractController
{
    public function index(): void
    {
        $user = (new User())->find(Auth::userId());
        $this->render('user/index.html.twig', ['title' => 'Compte administrateur', 'user' => $user]);
    }

    public function edit(array $params = []): void
    {
        $user = (new User())->find((int) $params['id']);
        $this->render('user/edit.html.twig', ['title' => 'Modifier le mot de passe', 'user' => $user]);
    }

    public function update(array $params = []): void
    {
        $id       = (int) $params['id'];
        $password = trim($_POST['password'] ?? '');
        $confirm  = trim($_POST['confirm']  ?? '');
        $errors   = [];

        if (strlen($password) < 6)  $errors[] = 'Le mot de passe doit faire au moins 6 caractères.';
        if ($password !== $confirm)  $errors[] = 'Les mots de passe ne correspondent pas.';

        if ($errors) {
            $user = (new User())->find($id);
            $this->render('user/edit.html.twig', ['title' => 'Modifier le mot de passe', 'user' => $user, 'errors' => $errors]);
            return;
        }

        (new User())->updatePassword($id, $password);
        $this->redirect('/users');
    }
}
