<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

class ArticleFeatures extends AbstractNode
{
    protected ?string $referenceFeatureSystemName = null;

    protected ?string $referenceFeatureGroupName = null;

    protected ?string $referenceFeatureGroupId = null;

    /** @var null|array<ArticleFeature> */
    protected ?array $features = null;

    public function getReferenceFeatureSystemName(): ?string
    {
        return $this->referenceFeatureSystemName;
    }

    public function setReferenceFeatureSystemName(?string $referenceFeatureSystemName): void
    {
        $this->referenceFeatureSystemName = $referenceFeatureSystemName;
    }

    public function getReferenceFeatureGroupName(): ?string
    {
        return $this->referenceFeatureGroupName;
    }

    public function setReferenceFeatureGroupName(?string $referenceFeatureGroupName): void
    {
        $this->referenceFeatureGroupName = $referenceFeatureGroupName;
    }

    public function getReferenceFeatureGroupId(): ?string
    {
        return $this->referenceFeatureGroupId;
    }

    public function setReferenceFeatureGroupId(?string $referenceFeatureGroupId): void
    {
        $this->referenceFeatureGroupId = $referenceFeatureGroupId;
    }

    /**
     * @return null|array<ArticleFeature>
     */
    public function getFeatures(): ?array
    {
        return $this->features;
    }

    /**
     * @param null|array<ArticleFeature> $features
     */
    public function setFeatures(?array $features): void
    {
        $this->features = $features;
    }

    public function addFeature(ArticleFeature $feature): void
    {
        $this->features[] = $feature;
    }
}
