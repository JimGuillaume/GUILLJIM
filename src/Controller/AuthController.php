<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\AbstractController;
use App\Core\Auth;
use App\Model\User;

class AuthController extends AbstractController
{
    public function showLogin(): void
    {
        $this->render('auth/login.html.twig');
    }

    public function handleLogin(): void
    {
        $login    = trim($_POST['login']    ?? '');
        $password = trim($_POST['password'] ?? '');

        if (Auth::attempt($login, $password)) {
            $this->redirect('/');
        }

        $this->render('auth/login.html.twig', [
            'error' => 'Login ou mot de passe incorrect.',
            'login' => $login,
        ]);
    }

    public function logout(): void
    {
        Auth::logout();
        $this->redirect('/login');
    }

    public function showSetup(): void
    {
        if (User::hasAdmin()) {
            $this->redirect('/login');
        }
        $this->render('auth/setup.html.twig');
    }

    public function handleSetup(): void
    {
        if (User::hasAdmin()) {
            $this->redirect('/login');
        }

        $login    = trim($_POST['login']    ?? '');
        $password = trim($_POST['password'] ?? '');
        $confirm  = trim($_POST['confirm']  ?? '');

        $errors = [];
        if ($login === '') {
            $errors[] = 'Le login est requis.';
        }
        if (strlen($password) < 6) {
            $errors[] = 'Le mot de passe doit contenir au moins 6 caractères.';
        }
        if ($password !== $confirm) {
            $errors[] = 'Les mots de passe ne correspondent pas.';
        }

        if ($errors) {
            $this->render('auth/setup.html.twig', ['errors' => $errors, 'login' => $login]);
            return;
        }

        User::createAdmin($login, $password);
        $this->redirect('/login');
    }
}
