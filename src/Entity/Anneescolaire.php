<?php
namespace gestionEtudiant2\Entity;

class Anneescolaire
{
    private int $id;
    private string $nom;
    private string $date;

    public function __construct(int $id, string $nom, ?string $date = null)
    {
        $this->id = $id;
        $this->nom = $nom;
        $this->date = $date;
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

    public function getDate(): ?string
    {
        return $this->date;
    }

    public function setDate(?string $date): self
    {
        $this->date = $date;
        return $this;
    }

     public static function toEntity(\stdClass $obj): Anneescolaire
    {
        return new Anneescolaire(
            id: $obj->id,
            nom: $obj->nom,
            date: $obj->date
            );
    }

}


