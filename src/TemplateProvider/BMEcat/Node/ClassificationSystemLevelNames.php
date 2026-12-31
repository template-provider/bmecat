<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

class ClassificationSystemLevelNames extends AbstractNode
{
    /** @var array<ClassificationSystemLevelName> */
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
