<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

class UpdateProducts extends AbstractNode
{
    protected int $previousVersion = 0;

    /** @var null|array<UpdateProductsArticle> */
    protected ?array $articles = null;

    /** @var null|array<ArticleToCatalogGroupMap> */
    protected ?array $articleToCatalogGroups = null;

    /**
     * @deprecated use getPreviousVersion()
     */
    public function getType(): int
    {
        return $this->previousVersion;
    }

    /**
     * @deprecated use setPreviousVersion()
     */
    public function setType(int $type): void
    {
        $this->previousVersion = $type;
    }

    /**
     * @return null|array<UpdateProductsArticle>
     */
    public function getArticles(): ?array
    {
        return $this->articles;
    }

    /**
     * @param null|array<UpdateProductsArticle> $articles
     */
    public function setArticles(?array $articles): void
    {
        $this->articles = $articles;
    }

    /**
     * @return null|array<ArticleToCatalogGroupMap>
     */
    public function getArticleToCatalogGroups(): ?array
    {
        return $this->articleToCatalogGroups;
    }

    /**
     * @param null|array<ArticleToCatalogGroupMap> $articleToCatalogGroups
     */
    public function setArticleToCatalogGroups(?array $articleToCatalogGroups): void
    {
        $this->articleToCatalogGroups = $articleToCatalogGroups;
    }

    public function getPreviousVersion(): int
    {
        return $this->previousVersion;
    }

    /**
     * The number of the transaction before this one, 0 after a new catalog.
     */
    public function setPreviousVersion(int $previousVersion): void
    {
        $this->previousVersion = $previousVersion;
    }

    public function addArticle(UpdateProductsArticle $article): void
    {
        $this->articles[] = $article;
    }
}
