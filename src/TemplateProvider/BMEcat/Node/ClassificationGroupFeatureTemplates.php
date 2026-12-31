<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

use JMS\Serializer\Annotation as Serializer;

#[Serializer\XmlRoot('CLASSIFICATION_GROUP_FEATURE_TEMPLATES')]
class ClassificationGroupFeatureTemplates extends AbstractNode
{
    /** @var array<ClassificationGroupFeatureTemplate> */
    #[Serializer\Expose]
    #[Serializer\Type('array<' . ClassificationGroupFeatureTemplate::class . '>')]
    #[Serializer\XmlList(entry: 'CLASSIFICATION_GROUP_FEATURE_TEMPLATE', inline: true)]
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
