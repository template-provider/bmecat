<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

use TemplateProvider\BMEcat\Type\ReferenceType;

class ArticleReference extends AbstractNode
{
    protected string $type = 'others';

    protected ?int $quantity = null;

    protected string $artIdTo = '';

    protected ?string $catalogId = null;

    protected ?string $catalogVersion = null;

    public function getType(): string
    {
        return $this->type;
    }

    public function setType(ReferenceType|string $type): void
    {
        $this->type = $type instanceof ReferenceType ? $type->value : $type;
    }

    public function getQuantity(): ?int
    {
        return $this->quantity;
    }

    public function setQuantity(?int $quantity): void
    {
        $this->quantity = $quantity;
    }

    public function getArtIdTo(): string
    {
        return $this->artIdTo;
    }

    public function setArtIdTo(string $artIdTo): void
    {
        $this->artIdTo = $artIdTo;
    }

    public function getCatalogId(): ?string
    {
        return $this->catalogId;
    }

    public function setCatalogId(?string $catalogId): void
    {
        $this->catalogId = $catalogId;
    }

    public function getCatalogVersion(): ?string
    {
        return $this->catalogVersion;
    }

    public function setCatalogVersion(?string $catalogVersion): void
    {
        $this->catalogVersion = $catalogVersion;
    }
}
