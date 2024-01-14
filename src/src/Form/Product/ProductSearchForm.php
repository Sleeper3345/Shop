<?php

namespace App\Form\Product;

use Doctrine\ORM\Mapping as ORM;

/**
 * Class ProductSearchForm
 * @package App\Form\Book
 */
class ProductSearchForm
{
    #[ORM\Column(name: "Название", length: 255, nullable: true)]
    private ?string $name = null;

    #[ORM\Column(nullable: true)]
    private ?float $price_from = null;

    #[ORM\Column(nullable: true)]
    private ?float $price_to = null;

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getPriceFrom(): ?float
    {
        return $this->price_from;
    }

    public function setPriceFrom(?float $price_from): static
    {
        $this->price_from = $price_from;

        return $this;
    }

    public function getPriceTo(): ?float
    {
        return $this->price_to;
    }

    public function setPriceTo(?float $price_to): static
    {
        $this->price_to = $price_to;

        return $this;
    }
}
