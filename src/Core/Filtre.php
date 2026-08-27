<?php

namespace gestionEtudiant2\Core;

class Filtre
{
    private ?int $classe;
    private ?int $statut;
    private ?string $recherche;

    public function __construct(
        ?int $classe = null,
        ?int $statut = null,
        ?string $recherche = null
    ) {
        $this->classe = $classe;
        $this->statut = $statut;
        $this->recherche = $recherche;
    }

    public function getClasse(): ?int
    {
        return $this->classe;
    }

    public function getStatut(): ?int
    {
        return $this->statut;
    }

    public function getRecherche(): ?string
    {
        return $this->recherche;
    }
}
