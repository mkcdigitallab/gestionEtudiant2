<?php

namespace gestionEtudiant2\Entity;

/**
 * Entité générée automatiquement à partir de la table "inscriptions"
 */
class Inscription
{
    private int $id;
    private ?int $anneeId;
    private ?int $eleveId;
    private ?int $classeId;

    public function __construct(int $id, ?int $anneeId = null, ?int $eleveId = null, ?int $classeId = null)
    {
        $this->id = $id;
        $this->anneeId = $anneeId;
        $this->eleveId = $eleveId;
        $this->classeId = $classeId;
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

    public function getAnneeId(): ?int
    {
        return $this->anneeId;
    }

    public function setAnneeId(?int $anneeId): self
    {
        $this->anneeId = $anneeId;
        return $this;
    }

    public function getEleveId(): ?int
    {
        return $this->eleveId;
    }

    public function setEleveId(?int $eleveId): self
    {
        $this->eleveId = $eleveId;
        return $this;
    }

    public function getClasseId(): ?int
    {
        return $this->classeId;
    }

    public function setClasseId(?int $classeId): self
    {
        $this->classeId = $classeId;
        return $this;
    }
}
