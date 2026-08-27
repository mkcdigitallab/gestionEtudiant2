<?php

require_once dirname(__DIR__) . '/autoload.php';

use gestionEtudiant2\Controller\ElevesETInscriptions;
use gestionEtudiant2\Core\Router;

$router = new Router();

$router->get(
    '/elevesetinscriptions',
    ElevesETInscriptions::class,
    'getElevesEtInscriptions'
);

$router->get(
    '/inscription',
    ElevesETInscriptions::class,
    'getInscription'
);

$router->dispatch();