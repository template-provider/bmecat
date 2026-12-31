<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

use TemplateProvider\BMEcat\Type\GroupType;

class ClassificationGroup extends AbstractNode
{
    protected ?string $type = null;

    protected ?int $level = null;

    protected string $id = '';

    protected string $name = '';

    protected ?string $description = null;

    protected ?ClassificationGroupSynonyms $classificationGroupsSynonyms = null;

    protected ?ClassificationGroupFeatureTemplates $classificationGroupsFeatureTemplates = null;

    protected ?string $parentId = null;

    public function getId(): string
    {
        return $this->id;
    }

    public function setId(string $id): void
    {
        $this->id = $id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): void
    {
        $this->description = $description;
    }

    public function getClassificationGroupsSynonyms(): ?ClassificationGroupSynonyms
    {
        return $this->classificationGroupsSynonyms;
    }

    public function setClassificationGroupsSynonyms(?ClassificationGroupSynonyms $classificationGroupsSynonyms): void
    {
        $this->classificationGroupsSynonyms = $classificationGroupsSynonyms;
    }

    public function getClassificationGroupsFeatureTemplates(): ?ClassificationGroupFeatureTemplates
    {
        return $this->classificationGroupsFeatureTemplates;
    }

    public function setClassificationGroupsFeatureTemplates(?ClassificationGroupFeatureTemplates $classificationGroupsFeatureTemplates): void
    {
        $this->classificationGroupsFeatureTemplates = $classificationGroupsFeatureTemplates;
    }

    public function getParentId(): ?string
    {
        return $this->parentId;
    }

    public function setParentId(?string $parentId): void
    {
        $this->parentId = $parentId;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(null|GroupType|string $type): void
    {
        $this->type = $type instanceof GroupType ? $type->value : $type;
    }

    public function getLevel(): ?int
    {
        return $this->level;
    }

    public function setLevel(?int $level): void
    {
        $this->level = $level;
    }
}
