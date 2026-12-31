<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

use JMS\Serializer\Annotation as Serializer;

#[Serializer\XmlRoot('CLASSIFICATION_SYSTEM_LEVEL_NAMES')]
class ClassificationSystemLevelNames extends AbstractNode
{
    /** @var array<ClassificationSystemLevelName> */
    #[Serializer\Expose]
    #[Serializer\Type('array<' . ClassificationSystemLevelName::class . '>')]
    #[Serializer\XmlList(entry: 'CLASSIFICATION_SYSTEM_LEVEL_NAME', inline: true)]
    protected array $levelName = [];

    /**
     * @return array<ClassificationSystemLevelName>
     */
    public function getLevelName(): array
    {
        return $this->levelName;
    }

    /**
     * @param array<ClassificationSystemLevelName> $levelName
     */
    public function setLevelName(array $levelName): void
    {
        $this->levelName = $levelName;
    }
}
