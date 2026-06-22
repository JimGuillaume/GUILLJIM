<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/vendor/autoload.php';

use App\Core\Router;

$router = new Router();

// --- Auth / Setup ---
$router->get('/setup',      'AuthController@showSetup');
$router->post('/setup-post','AuthController@handleSetup');
$router->get('/login',      'AuthController@showLogin');
$router->post('/login-post','AuthController@handleLogin');
$router->get('/logout',     'AuthController@logout');

// --- Home (stats) ---
$router->get('/', 'HomeController@index');

// --- Users ---
$router->get('/users',              'UserController@index');
$router->get('/users/edit/{id}',    'UserController@edit');
$router->post('/users/edit/{id}',   'UserController@update');

// --- Fonctions ---
$router->get('/fonctions',              'FonctionController@index');
$router->get('/fonctions/create',       'FonctionController@create');
$router->post('/fonctions/create',      'FonctionController@store');
$router->get('/fonctions/edit/{id}',    'FonctionController@edit');
$router->post('/fonctions/edit/{id}',   'FonctionController@update');
$router->post('/fonctions/delete/{id}', 'FonctionController@delete');

// --- Techniciens ---
$router->get('/tech',              'TechController@index');
$router->get('/tech/create',       'TechController@create');
$router->post('/tech/create',      'TechController@store');
$router->get('/tech/edit/{id}',    'TechController@edit');
$router->post('/tech/edit/{id}',   'TechController@update');
$router->post('/tech/delete/{id}', 'TechController@delete');
$router->get('/tech/{id}',         'TechController@show');

// --- Projets ---
$router->get('/projets',              'ProjetController@index');
$router->get('/projets/create',       'ProjetController@create');
$router->post('/projets/create',      'ProjetController@store');
$router->get('/projets/edit/{id}',    'ProjetController@edit');
$router->post('/projets/edit/{id}',   'ProjetController@update');
$router->post('/projets/delete/{id}', 'ProjetController@delete');
$router->get('/projets/{id}',         'ProjetController@show');

// --- Jobs (Tickets) ---
$router->get('/jobs',              'JobController@index');
$router->get('/jobs/create',       'JobController@create');
$router->post('/jobs/create',      'JobController@store');
$router->get('/jobs/edit/{id}',    'JobController@edit');
$router->post('/jobs/edit/{id}',   'JobController@update');
$router->post('/jobs/delete/{id}', 'JobController@delete');

$router->dispatch();
