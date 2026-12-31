<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

use JMS\Serializer\Annotation as Serializer;

#[Serializer\XmlRoot('T_NEW_CATALOG')]
class NewCatalog extends AbstractNode
{
    /** @var null|array<FeatureSystem> */
    #[Serializer\Expose]
    #[Serializer\Type('array<' . FeatureSystem::class . '>')]
    #[Serializer\XmlList(entry: 'FEATURE_SYSTEM', inline: true)]
    protected ?array $featuresSystems = null;

    /** @var null|array<ClassificationSystem> */
    #[Serializer\Expose]
    #[Serializer\Type('array<' . ClassificationSystem::class . '>')]
    #[Serializer\XmlList(entry: 'CLASSIFICATION_SYSTEM', inline: true)]
    protected ?array $classificationSystems = null;

    /** @var null|array<NewCatalogArticle> */
    #[Serializer\Expose]
    #[Serializer\Type('array<' . NewCatalogArticle::class . '>')]
    #[Serializer\XmlList(entry: 'ARTICLE', inline: true)]
    protected ?array $articles = null;

    /** @var null|array<CatalogGroupSystem> */
    #[Serializer\Expose]
    #[Serializer\Type('array<' . CatalogGroupSystem::class . '>')]
    #[Serializer\XmlList(entry: 'CATALOG_GROUP_SYSTEM', inline: true)]
    protected ?array $catalogGroupSystems = null;

    /** @var null|array<ArticleToCatalogGroupMap> */
    #[Serializer\Expose]
    #[Serializer\Type('array<' . ArticleToCatalogGroupMap::class . '>')]
    #[Serializer\XmlList(entry: 'ARTICLE_TO_CATALOGGROUP_MAP', inline: true)]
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
