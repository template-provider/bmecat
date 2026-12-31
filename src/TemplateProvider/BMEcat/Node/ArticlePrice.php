<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

use TemplateProvider\BMEcat\Type\PriceType;

class ArticlePrice extends AbstractNode
{
    protected string $type = 'gros_list';

    protected ?float $price = null;

    protected ?string $currency = null;

    protected ?float $tax = null;

    protected ?float $priceFactor = null;

    protected ?float $lowerBound = null;

    /** @var null|array<Territory> */
    protected ?array $territories = null;

    public function getType(): string
    {
        return $this->type;
    }

    public function setType(PriceType|string $type): void
    {
        $this->type = $type instanceof PriceType ? $type->value : $type;
    }

    public function getPrice(): ?float
    {
        return $this->price;
    }

    public function setPrice(?float $price): void
    {
        $this->price = $price;
    }

    public function getCurrency(): ?string
    {
        return $this->currency;
    }

    public function setCurrency(?string $currency): void
    {
        $this->currency = $currency;
    }

    public function getTax(): ?float
    {
        return $this->tax;
    }

    public function setTax(?float $tax): void
    {
        $this->tax = $tax;
    }

    public function getPriceFactor(): ?float
    {
        return $this->priceFactor;
    }

    public function setPriceFactor(?float $priceFactor): void
    {
        $this->priceFactor = $priceFactor;
    }

    public function getLowerBound(): ?float
    {
        return $this->lowerBound;
    }

    public function setLowerBound(?float $lowerBound): void
    {
        $this->lowerBound = $lowerBound;
    }

    /**
     * @return null|array<Territory>
     */
    public function getTerritories(): ?array
    {
        return $this->territories;
    }

    /**
     * @param null|array<Territory> $territories
     */
    public function setTerritories(?array $territories): void
    {
        $this->territories = $territories;
    }
}
