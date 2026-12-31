<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

class UpdatePrices extends AbstractNode
{
    protected int $previousVersion = 0;

    /** @var null|array<UpdatePricesArticle> */
    protected ?array $articles = null;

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
     * @return null|array<UpdatePricesArticle>
     */
    public function getArticles(): ?array
    {
        return $this->articles;
    }

    /**
     * @param null|array<UpdatePricesArticle> $articles
     */
    public function setArticles(?array $articles): void
    {
        $this->articles = $articles;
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

    public function addArticle(UpdatePricesArticle $article): void
    {
        $this->articles[] = $article;
    }
}
