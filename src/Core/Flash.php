<?php

declare(strict_types=1);

namespace App\Core;

class Flash
{
    public static function set(string $type, string $message): void
    {
        Auth::start();
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    // Récupère le message flash et le supprime de la session.
    public static function get(): ?array
    {
        Auth::start();
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        return $flash;
    }
}
