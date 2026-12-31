<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

class ArticleOrderDetails extends AbstractNode
{
    protected string $orderUnit = '';

    protected ?string $contentUnit = null;

    protected ?float $noCuPerOu = null;

    protected ?float $priceQuantity = null;

    protected ?int $quantityMin = null;

    protected ?int $quantityInterval = null;

    public function getOrderUnit(): string
    {
        return $this->orderUnit;
    }

    public function setOrderUnit(string $orderUnit): void
    {
        $this->orderUnit = $orderUnit;
    }

    public function getContentUnit(): ?string
    {
        return $this->contentUnit;
    }

    public function setContentUnit(?string $contentUnit): void
    {
        $this->contentUnit = $contentUnit;
    }

    public function getNoCuPerOu(): ?float
    {
        return $this->noCuPerOu;
    }

    public function setNoCuPerOu(?float $noCuPerOu): void
    {
        $this->noCuPerOu = $noCuPerOu;
    }

    public function getPriceQuantity(): ?float
    {
        return $this->priceQuantity;
    }

    public function setPriceQuantity(?float $priceQuantity): void
    {
        $this->priceQuantity = $priceQuantity;
    }

    public function getQuantityMin(): ?int
    {
        return $this->quantityMin;
    }

    public function setQuantityMin(?int $quantityMin): void
    {
        $this->quantityMin = $quantityMin;
    }

    public function getQuantityInterval(): ?int
    {
        return $this->quantityInterval;
    }

    public function setQuantityInterval(?int $quantityInterval): void
    {
        $this->quantityInterval = $quantityInterval;
    }
}
