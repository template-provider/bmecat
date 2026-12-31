<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

class FeatureSystem extends AbstractNode
{
    protected string $featureSystemName = '';

    protected ?string $featureSystemDescription = null;

    /** @var array<FeatureGroup> */
    protected array $featureGroup = [];

    public function getFeatureSystemName(): string
    {
        return $this->featureSystemName;
    }

    public function setFeatureSystemName(string $featureSystemName): void
    {
        $this->featureSystemName = $featureSystemName;
    }

    public function getFeatureSystemDescription(): ?string
    {
        return $this->featureSystemDescription;
    }

    public function setFeatureSystemDescription(?string $featureSystemDescription): void
    {
        $this->featureSystemDescription = $featureSystemDescription;
    }

    /**
     * @return array<FeatureGroup>
     */
    public function getFeatureGroup(): array
    {
        return $this->featureGroup;
    }

    /**
     * @param array<FeatureGroup> $featureGroup
     */
    public function setFeatureGroup(array $featureGroup): void
    {
        $this->featureGroup = $featureGroup;
    }
}
