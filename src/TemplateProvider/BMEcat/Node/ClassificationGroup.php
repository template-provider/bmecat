<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

use JMS\Serializer\Annotation as Serializer;
use TemplateProvider\BMEcat\Type\GroupType;

#[Serializer\XmlRoot('CLASSIFICATION_GROUP')]
class ClassificationGroup extends AbstractNode
{
    #[Serializer\Expose]
    #[Serializer\Type('string')]
    #[Serializer\XmlAttribute]
    protected ?string $type = null;

    #[Serializer\Expose]
    #[Serializer\Type('int')]
    #[Serializer\XmlAttribute]
    protected ?int $level = null;

    #[Serializer\Expose]
    #[Serializer\Type('string')]
    #[Serializer\SerializedName('CLASSIFICATION_GROUP_ID')]
    protected string $id = '';

    #[Serializer\Expose]
    #[Serializer\Type('string')]
    #[Serializer\SerializedName('CLASSIFICATION_GROUP_NAME')]
    protected string $name = '';

    #[Serializer\Expose]
    #[Serializer\Type('string')]
    #[Serializer\SerializedName('CLASSIFICATION_GROUP_DESCR')]
    protected ?string $description = null;

    #[Serializer\Expose]
    #[Serializer\Type(ClassificationGroupSynonyms::class)]
    #[Serializer\SerializedName('CLASSIFICATION_GROUP_SYNONYMS')]
    protected ?ClassificationGroupSynonyms $classificationGroupsSynonyms = null;

    #[Serializer\Expose]
    #[Serializer\Type(ClassificationGroupFeatureTemplates::class)]
    #[Serializer\SerializedName('CLASSIFICATION_GROUP_FEATURE_TEMPLATES')]
    protected ?ClassificationGroupFeatureTemplates $classificationGroupsFeatureTemplates = null;

    #[Serializer\Expose]
    #[Serializer\Type('string')]
    #[Serializer\SerializedName('CLASSIFICATION_GROUP_PARENT_ID')]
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
