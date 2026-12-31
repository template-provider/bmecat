<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

use TemplateProvider\BMEcat\Type\UpdateMode;

class ArticleToCatalogGroupMap extends AbstractNode
{
    protected ?string $mode = null;

    protected string $artId = '';

    protected string $catalogGroupId = '';

    protected ?string $articleToCatalogGroupMapOrder = null;

    public function getArtId(): string
    {
        return $this->artId;
    }

    public function setArtId(string $artId): void
    {
        $this->artId = $artId;
    }

    public function getCatalogGroupId(): string
    {
        return $this->catalogGroupId;
    }

    public function setCatalogGroupId(string $catalogGroupId): void
    {
        $this->catalogGroupId = $catalogGroupId;
    }

    public function getArticleToCatalogGroupMapOrder(): ?string
    {
        return $this->articleToCatalogGroupMapOrder;
    }

    public function setArticleToCatalogGroupMapOrder(?string $articleToCatalogGroupMapOrder): void
    {
        $this->articleToCatalogGroupMapOrder = $articleToCatalogGroupMapOrder;
    }

    public function getMode(): ?string
    {
        return $this->mode;
    }

    /**
     * Needed in UpdateProducts, and only there: whether to add or to delete the assignment.
     */
    public function setMode(null|string|UpdateMode $mode): void
    {
        $this->mode = $mode instanceof UpdateMode ? $mode->value : $mode;
    }
}
