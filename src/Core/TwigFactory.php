<?php

declare(strict_types=1);

namespace App\Core;

use Twig\Environment;
use Twig\Extension\DebugExtension;
use Twig\Loader\FilesystemLoader;

class TwigFactory
{
    public static function create(): Environment
    {
        $loader = new FilesystemLoader(dirname(__DIR__, 2) . '/templates');

        $twig = new Environment($loader, [
            'cache'       => dirname(__DIR__, 2) . '/var/cache/twig',
            'debug'       => true,
            'auto_reload' => true,
        ]);

        $twig->addExtension(new DebugExtension());

        return $twig;
    }
}
