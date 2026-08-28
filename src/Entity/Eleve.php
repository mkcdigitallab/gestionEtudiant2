<?php

namespace gestionEtudiant2\Entity;




class Eleve
{
    private int $id;
    private string $nom;
    private string $prenom;
    private string $matricule;
    private string $etablissement;
    private ?int $responsbleId;
    private ?int $statutId;
    private ?int $classeId;

    public function __construct(int $id, string $nom, string $prenom, string $matricule, string $etablissement, ?int $responsbleId = null, ?int $statutId = null, ?int $classeId = null)
    {
        $this->id = $id;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->matricule = $matricule;
        $this->etablissement = $etablissement;
        $this->responsbleId = $responsbleId;
        $this->statutId = $statutId;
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

    public function getNom(): string
    {
        return $this->nom;
    }

    public function setNom(string $nom): self
    {
        $this->nom = $nom;
        return $this;
    }

    public function getPrenom(): string
    {
        return $this->prenom;
    }

    public function setPrenom(string $prenom): self
    {
        $this->prenom = $prenom;
        return $this;
    }

    public function getMatricule(): string
    {
        return $this->matricule;
    }

    public function setMatricule(string $matricule): self
    {
        $this->matricule = $matricule;
        return $this;
    }

    public function getEtablissement(): string
    {
        return $this->etablissement;
    }

    public function setEtablissement(string $etablissement): self
    {
        $this->etablissement = $etablissement;
        return $this;
    }

    public function getResponsbleId(): ?int
    {
        return $this->responsbleId;
    }

    public function setResponsbleId(?int $responsbleId): self
    {
        $this->responsbleId = $responsbleId;
        return $this;
    }

    public function getStatutId(): ?int
    {
        return $this->statutId;
    }

    public function setStatutId(?int $statutId): self
    {
        $this->statutId = $statutId;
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
