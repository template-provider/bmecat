<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

use JMS\Serializer\Annotation as Serializer;

#[Serializer\XmlRoot('CLASSIFICATION_GROUPS')]
class ClassificationGroups extends AbstractNode
{
    /** @var array<ClassificationGroup> */
    #[Serializer\Expose]
    #[Serializer\Type('array<' . ClassificationGroup::class . '>')]
    #[Serializer\XmlList(entry: 'CLASSIFICATION_GROUP', inline: true)]
    protected array $classificationGroups = [];

    /**
     * @return array<ClassificationGroup>
     */
    public function getClassificationGroups(): array
    {
        return $this->classificationGroups;
    }

    /**
     * @param array<ClassificationGroup> $classificationGroups
     */
    public function setClassificationGroups(array $classificationGroups): void
    {
        $this->classificationGroups = $classificationGroups;
    }
}
