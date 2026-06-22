<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\AbstractController;
use App\Model\Tech;
use App\Model\Job;
use App\Model\Projet;

class HomeController extends AbstractController
{
    public function index(): void
    {
        $this->render('home/index.html.twig', [
            'title'      => 'Accueil',
            'nbTech'     => (new Tech())->count(),
            'nbJobs'     => (new Job())->count(),
            'nbProjets'  => (new Projet())->count(),
        ]);
    }
}
