<?php

namespace App\Form\Book;

use Doctrine\ORM\Mapping as ORM;

/**
 * Class BookSearchForm
 * @package App\Form\Book
 */
class BookSearchForm
{
    #[ORM\Column(name: "Название", length: 255, nullable: true)]
    private ?string $name = null;

    #[ORM\Column(length: 4, nullable: true)]
    private ?string $year_from = null;

    #[ORM\Column(length: 4, nullable: true)]
    private ?string $year_to = null;

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getYearFrom(): ?string
    {
        return $this->year_from;
    }

    public function setYearFrom(?string $year_from): static
    {
        $this->year_from = $year_from;

        return $this;
    }

    public function getYearTo(): ?string
    {
        return $this->year_to;
    }

    public function setYearTo(?string $year_to): static
    {
        $this->year_to = $year_to;

        return $this;
    }
}
