<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

class ClassificationSystem extends AbstractNode
{
    protected string $name = '';

    protected ?string $fullName = null;

    protected ?string $version = null;

    protected ?string $description = null;

    protected ?int $levels = null;

    protected ?ClassificationSystemLevelNames $levelNames = null;

    protected ?AllowedValues $allowedValues = null;

    protected ?Units $units = null;

    protected ?ClassificationSystemFeatureTemplates $classificationSystemFeatureTemplates = null;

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
