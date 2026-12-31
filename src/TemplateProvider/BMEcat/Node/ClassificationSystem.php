<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

use JMS\Serializer\Annotation as Serializer;

#[Serializer\XmlRoot('CLASSIFICATION_SYSTEM')]
class ClassificationSystem extends AbstractNode
{
    #[Serializer\Expose]
    #[Serializer\Type('string')]
    #[Serializer\SerializedName('CLASSIFICATION_SYSTEM_NAME')]
    protected string $name = '';

    #[Serializer\Expose]
    #[Serializer\Type('string')]
    #[Serializer\SerializedName('CLASSIFICATION_SYSTEM_FULLNAME')]
    protected ?string $fullName = null;

    #[Serializer\Expose]
    #[Serializer\Type('string')]
    #[Serializer\SerializedName('CLASSIFICATION_SYSTEM_VERSION')]
    protected ?string $version = null;

    #[Serializer\Expose]
    #[Serializer\Type('string')]
    #[Serializer\SerializedName('CLASSIFICATION_SYSTEM_DESCR')]
    protected ?string $description = null;

    #[Serializer\Expose]
    #[Serializer\Type('int')]
    #[Serializer\SerializedName('CLASSIFICATION_SYSTEM_LEVELS')]
    protected ?int $levels = null;

    #[Serializer\Expose]
    #[Serializer\Type(ClassificationSystemLevelNames::class)]
    #[Serializer\SerializedName('CLASSIFICATION_SYSTEM_LEVEL_NAMES')]
    protected ?ClassificationSystemLevelNames $levelNames = null;

    #[Serializer\Expose]
    #[Serializer\Type(AllowedValues::class)]
    #[Serializer\SerializedName('ALLOWED_VALUES')]
    protected ?AllowedValues $allowedValues = null;

    #[Serializer\Expose]
    #[Serializer\Type(Units::class)]
    #[Serializer\SerializedName('UNITS')]
    protected ?Units $units = null;

    #[Serializer\Expose]
    #[Serializer\Type(ClassificationSystemFeatureTemplates::class)]
    #[Serializer\SerializedName('CLASSIFICATION_SYSTEM_FEATURE_TEMPLATES')]
    protected ?ClassificationSystemFeatureTemplates $classificationSystemFeatureTemplates = null;

    #[Serializer\Expose]
    #[Serializer\Type(ClassificationGroups::class)]
    #[Serializer\SerializedName('CLASSIFICATION_GROUPS')]
    protected ?ClassificationGroups $classificationGroups = null;

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getFullName(): ?string
    {
        return $this->fullName;
    }

    public function setFullName(?string $fullName): void
    {
        $this->fullName = $fullName;
    }

    public function getVersion(): ?string
    {
        return $this->version;
    }

    public function setVersion(?string $version): void
    {
        $this->version = $version;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): void
    {
        $this->description = $description;
    }

    public function getLevels(): ?int
    {
        return $this->levels;
    }

    public function setLevels(?int $levels): void
    {
        $this->levels = $levels;
    }

    public function getLevelNames(): ?ClassificationSystemLevelNames
    {
        return $this->levelNames;
    }

    public function setLevelNames(?ClassificationSystemLevelNames $levelNames): void
    {
        $this->levelNames = $levelNames;
    }

    public function getAllowedValues(): ?AllowedValues
    {
        return $this->allowedValues;
    }

    public function setAllowedValues(?AllowedValues $allowedValues): void
    {
        $this->allowedValues = $allowedValues;
    }

    public function getUnits(): ?Units
    {
        return $this->units;
    }

    public function setUnits(?Units $units): void
    {
        $this->units = $units;
    }

    public function getClassificationSystemFeatureTemplates(): ?ClassificationSystemFeatureTemplates
    {
        return $this->classificationSystemFeatureTemplates;
    }

    public function setClassificationSystemFeatureTemplates(?ClassificationSystemFeatureTemplates $classificationSystemFeatureTemplates): void
    {
        $this->classificationSystemFeatureTemplates = $classificationSystemFeatureTemplates;
    }

    public function getClassificationGroups(): ?ClassificationGroups
    {
        return $this->classificationGroups;
    }

    public function setClassificationGroups(?ClassificationGroups $classificationGroups): void
    {
        $this->classificationGroups = $classificationGroups;
    }
}
