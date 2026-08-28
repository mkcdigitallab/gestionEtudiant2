<?php

namespace gestionEtudiant2\Entity;

/**
 * Entité générée automatiquement à partir de la table "classes"
 */
class Classe
{
    private int $id;
    private string $nomclasse;

    public function __construct(int $id, string $nomclasse)
    {
        $this->id = $id;
        $this->nomclasse = $nomclasse;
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

    public function getNomclasse(): string
    {
        return $this->nomclasse;
    }

    public function setNomclasse(string $nomclasse): self
    {
        $this->nomclasse = $nomclasse;
        return $this;
    }
}
