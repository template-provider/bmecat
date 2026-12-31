<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

use JMS\Serializer\Annotation as Serializer;

#[Serializer\XmlRoot('T_UPDATE_PRODUCTS')]
class UpdateProducts extends AbstractNode
{
    #[Serializer\Expose]
    #[Serializer\Type('int')]
    #[Serializer\SerializedName('prev_version')]
    #[Serializer\XmlAttribute]
    protected int $previousVersion = 0;

    /** @var null|array<UpdateProductsArticle> */
    #[Serializer\Expose]
    #[Serializer\Type('array<' . UpdateProductsArticle::class . '>')]
    #[Serializer\XmlList(entry: 'ARTICLE', inline: true)]
    protected ?array $articles = null;

    /** @var null|array<ArticleToCatalogGroupMap> */
    #[Serializer\Expose]
    #[Serializer\Type('array<' . ArticleToCatalogGroupMap::class . '>')]
    #[Serializer\XmlList(entry: 'ARTICLE_TO_CATALOGGROUP_MAP', inline: true)]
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
