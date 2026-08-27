<?php

namespace gestionEtudiant2\Controller;

use gestionEtudiant2\Repository\EtudiantsRepository;
use gestionEtudiant2\Core\Pagination;
use gestionEtudiant2\Core\Filtre;

class ElevesETInscriptions
{
    public int $page;

    public function getElevesEtInscriptions(): void
    {
        $page = isset($_GET['page'])
            ? max(1, (int) $_GET['page'])
            : 1;

        $parPage = 3;

        $classe = isset($_GET['classe']) && $_GET['classe'] !== ''
            ? (int) $_GET['classe']
            : null;

        $statut = isset($_GET['statut']) && $_GET['statut'] !== ''
            ? (int) $_GET['statut']
            : null;

        $recherche = isset($_GET['search']) && trim($_GET['search']) !== ''
            ? trim($_GET['search'])
            : null;

        $filtre = new Filtre(
            $classe,
            $statut,
            $recherche
        );

        $etudiantsrepository = new EtudiantsRepository();

        $classes = $etudiantsrepository->getClasses();

        $statuts = $etudiantsrepository->getStatuts();

        $total = (int) $etudiantsrepository
            ->nombreEleve($filtre)
            ->total;

        $pagination = new Pagination(
            $page,
            $parPage,
            $total
        );

        $offset = $pagination->getOffset();

        $etudiants = $etudiantsrepository->getAll(
            $parPage,
            $offset,
            $filtre
        );

        require_once dirname(__DIR__)
            . '/vews/ElevesEtInscriptions/index.html.php';
    }
    public function getInscription(){
        require_once dirname(__DIR__).'/vews/Inscriptios/Index.php';
    }
}