<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

class ClassificationGroups extends AbstractNode
{
    /** @var array<ClassificationGroup> */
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
