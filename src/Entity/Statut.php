<?php

namespace gestionEtudiant2\Entity;

/**
 * Entité générée automatiquement à partir de la table "statuts"
 */
class Statut
{
    private int $id;
    private string $nomrole;

    public function __construct(int $id, string $nomrole)
    {
        $this->id = $id;
        $this->nomrole = $nomrole;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): self
    {
        $this->id = $id;
        return $this;
    }

    public function getNomrole(): string
    {
        return $this->nomrole;
    }

    public function setNomrole(string $nomrole): self
    {
        $this->nomrole = $nomrole;
        return $this;
    }
}
