<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

class NewCatalog extends AbstractNode
{
    /** @var null|array<FeatureSystem> */
    protected ?array $featuresSystems = null;

    /** @var null|array<ClassificationSystem> */
    protected ?array $classificationSystems = null;

    /** @var null|array<NewCatalogArticle> */
    protected ?array $articles = null;

    /** @var null|array<CatalogGroupSystem> */
    protected ?array $catalogGroupSystems = null;

    /** @var null|array<ArticleToCatalogGroupMap> */
    protected ?array $articleToCatalogGroups = null;

    /**
     * @return null|array<FeatureSystem>
     */
    public function getFeaturesSystems(): ?array
    {
        return $this->featuresSystems;
    }

    /**
     * @param null|array<FeatureSystem> $featuresSystems
     */
    public function setFeaturesSystems(?array $featuresSystems): void
    {
        $this->featuresSystems = $featuresSystems;
    }

    /**
     * @return null|array<ClassificationSystem>
     */
    public function getClassificationSystems(): ?array
    {
        return $this->classificationSystems;
    }

    /**
     * @param null|array<ClassificationSystem> $classificationSystems
     */
    public function setClassificationSystems(?array $classificationSystems): void
    {
        $this->classificationSystems = $classificationSystems;
    }

    /**
     * @return null|array<NewCatalogArticle>
     */
    public function getArticles(): ?array
    {
        return $this->articles;
    }

    /**
     * @param null|array<NewCatalogArticle> $articles
     */
    public function setArticles(?array $articles): void
    {
        $this->articles = $articles;
    }

    public function addArticle(NewCatalogArticle $article): void
    {
        $this->articles[] = $article;
    }

    /**
     * @return null|array<CatalogGroupSystem>
     */
    public function getCatalogGroupSystems(): ?array
    {
        return $this->catalogGroupSystems;
    }

    /**
     * @param null|array<CatalogGroupSystem> $catalogGroupSystems
     */
    public function setCatalogGroupSystems(?array $catalogGroupSystems): void
    {
        $this->catalogGroupSystems = $catalogGroupSystems;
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
}
