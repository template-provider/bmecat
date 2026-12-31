<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

use JMS\Serializer\Annotation as Serializer;

#[Serializer\XmlRoot('CLASSIFICATION_SYSTEM_FEATURE_TEMPLATES')]
class ClassificationSystemFeatureTemplates extends AbstractNode
{
    /** @var array<ClassificationSystemFeatureTemplate> */
    #[Serializer\Expose]
    #[Serializer\Type('array<' . ClassificationSystemFeatureTemplate::class . '>')]
    #[Serializer\XmlList(entry: 'CLASSIFICATION_SYSTEM_FEATURE_TEMPLATE', inline: true)]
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
