<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

class ClassificationSystemFeatureTemplates extends AbstractNode
{
    /** @var array<ClassificationSystemFeatureTemplate> */
    protected array $featureTemplates = [];

    /**
     * @return array<ClassificationSystemFeatureTemplate>
     */
    public function getFeatureTemplates(): array
    {
        return $this->featureTemplates;
    }

    /**
     * @param array<ClassificationSystemFeatureTemplate> $featureTemplates
     */
    public function setFeatureTemplates(array $featureTemplates): void
    {
        $this->featureTemplates = $featureTemplates;
    }
}
