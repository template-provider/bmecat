<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

class FeatureGroup extends AbstractNode
{
    protected string $featureGroupId = '';

    protected string $featureGroupName = '';

    /** @var null|array<FeatureTemplate> */
    protected ?array $featureTemplates = null;

    protected ?string $featureGroupDescription = null;

    public function getFeatureGroupId(): string
    {
        return $this->featureGroupId;
    }

    public function setFeatureGroupId(string $featureGroupId): void
    {
        $this->featureGroupId = $featureGroupId;
    }

    public function getFeatureGroupName(): string
    {
        return $this->featureGroupName;
    }

    public function setFeatureGroupName(string $featureGroupName): void
    {
        $this->featureGroupName = $featureGroupName;
    }

    /**
     * @return null|array<FeatureTemplate>
     */
    public function getFeatureTemplates(): ?array
    {
        return $this->featureTemplates;
    }

    /**
     * @param null|array<FeatureTemplate> $featureTemplates
     */
    public function setFeatureTemplates(?array $featureTemplates): void
    {
        $this->featureTemplates = $featureTemplates;
    }

    public function getFeatureGroupDescription(): ?string
    {
        return $this->featureGroupDescription;
    }

    public function setFeatureGroupDescription(?string $featureGroupDescription): void
    {
        $this->featureGroupDescription = $featureGroupDescription;
    }
}
