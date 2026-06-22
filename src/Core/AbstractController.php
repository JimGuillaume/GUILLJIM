<?php

declare(strict_types=1);

namespace App\Core;

use Twig\Environment;

//Classe Abstraite permettant de gérer twig et les redirections,
//Render envoie a twig : le baseURL, le login de l'utilisateur et les messages flash
//Reddirect redirige vers une page en prenant en compte le baseURL
abstract class AbstractController
{
    public function __construct(protected Environment $twig) {}


    protected function render(string $template, array $data = []): void
    {
        $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
        $data['base']       = $base === '.' ? '' : $base;
        $data['authLogin']  = Auth::userLogin();
        $data['flash']      = Flash::get();

        echo $this->twig->render($template, $data);
    }

    protected function redirect(string $path): never
    {
        $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
        $base = $base === '.' ? '' : $base;
        header('Location: ' . $base . $path);
        exit;
    }
}
