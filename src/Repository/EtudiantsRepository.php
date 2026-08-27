<?php

namespace gestionEtudiant2\Repository;

use gestionEtudiant2\Core\Database;
use gestionEtudiant2\Core\Filtre;

class EtudiantsRepository
{
    
    public function getAll(
        int $parPage,
        int $offset,
        Filtre $filtre
    ): array {

        $sql = "
            SELECT
                e.id,
                CONCAT(e.prenom, ' ', e.nom) AS eleves,
                e.matricule,
                c.nomclasse AS classe,
                e.etablissement,
                CONCAT(r.nom, ' ', r.prenom) AS responsable,
                s.nomrole AS statut

            FROM eleves e

            LEFT JOIN classes c
                ON e.classe_id = c.id

            LEFT JOIN responsables r
                ON e.responsble_id = r.id

            LEFT JOIN statuts s
                ON e.statut_id = s.id

            WHERE 1 = 1
        ";

        $params = [];

        // Filtre classe
        if ($filtre->getClasse() !== null) {

            $sql .= " AND e.classe_id = :classe";

            $params['classe'] = $filtre->getClasse();
        }

        // Filtre statut
        if ($filtre->getStatut() !== null) {

            $sql .= " AND e.statut_id = :statut";

            $params['statut'] = $filtre->getStatut();
        }

        // Filtre recherche (nom, prénom, matricule)
        if ($filtre->getRecherche() !== null) {

            $sql .= " AND (
                CONCAT(e.prenom, ' ', e.nom) ILIKE :recherche
                OR e.matricule ILIKE :recherche
            )";

            $params['recherche'] = '%' . $filtre->getRecherche() . '%';
        }

        $sql .= "
            ORDER BY e.id DESC
            LIMIT :limit::int
            OFFSET :offset::int
        ";

        $params['limit'] = $parPage;
        $params['offset'] = $offset;

        return Database::executeQuery(
            $sql,
            $params,
            false
        );
    }



    public function nombreEleve(
        Filtre $filtre
    ): object {

        $sql = "
            SELECT COUNT(e.id) AS total
            FROM eleves e
            WHERE 1 = 1
        ";

        $params = [];

        if ($filtre->getClasse() !== null) {

            $sql .= " AND e.classe_id = :classe";

            $params['classe'] = $filtre->getClasse();
        }

        if ($filtre->getStatut() !== null) {

            $sql .= " AND e.statut_id = :statut";

            $params['statut'] = $filtre->getStatut();
        }

        if ($filtre->getRecherche() !== null) {

            $sql .= " AND (
                CONCAT(e.prenom, ' ', e.nom) ILIKE :recherche
                OR e.matricule ILIKE :recherche
            )";

            $params['recherche'] = '%' . $filtre->getRecherche() . '%';
        }

        return Database::executeQuery(
            $sql,
            $params,
            true
        );
    }


  
    public function getClasses(): array
    {
        $sql = "
            SELECT
                id,
                nomclasse
            FROM classes
            ORDER BY nomclasse ASC
        ";

        return Database::query($sql, false);
    }


    public function getStatuts(): array
    {
        $sql = "
            SELECT
                id,
                nomrole
            FROM statuts
            ORDER BY nomrole ASC
        ";

        return Database::query($sql, false);
    }
}