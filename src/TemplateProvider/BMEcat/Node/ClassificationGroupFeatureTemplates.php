<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

class ClassificationGroupFeatureTemplates extends AbstractNode
{
    /** @var array<ClassificationGroupFeatureTemplate> */
    protected array $featureTemplates = [];

    /**
     * @return array<ClassificationGroupFeatureTemplate>
     */
    public function getFeatureTemplates(): array
    {
        return $this->featureTemplates;
    }

    /**
     * @param array<ClassificationGroupFeatureTemplate> $featureTemplates
     */
    public function setFeatureTemplates(array $featureTemplates): void
    {
        $this->featureTemplates = $featureTemplates;
    }
}
