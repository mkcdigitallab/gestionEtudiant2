<?php

namespace gestionEtudiant2\Core;

class Pagination
{
    public int $page;
    public int $parPage;
    public int $total;

    public function __construct(
        int $page,
        int $parPage,
        int $total
    ) {
        $this->page = $page;
        $this->parPage = $parPage;
        $this->total = $total;
    }

    public function getOffset(): int
    {
        return ($this->page - 1) * $this->parPage;
    }

    public function getTotalPages(): int
    {
        return (int) ceil($this->total / $this->parPage);
    }

    public function getPage(): int
    {
        return $this->page;
    }

    public function getPages(): array
    {
        return range(1, $this->getTotalPages());
    }
}