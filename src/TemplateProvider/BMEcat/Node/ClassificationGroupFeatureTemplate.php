<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

class ClassificationGroupFeatureTemplate extends AbstractNode
{
    protected string $idRef = '';

    protected bool $mandatory = false;

    protected string $dataType = '';

    protected ?string $unit = null;

    protected ?int $order = null;

    protected ?FeatureAllowedValues $featureAllowedValues = null;

    public function getIdRef(): string
    {
        return $this->idRef;
    }

    public function setIdRef(string $idRef): void
    {
        $this->idRef = $idRef;
    }

    public function isMandatory(): bool
    {
        return $this->mandatory;
    }

    public function setMandatory(bool $mandatory): void
    {
        $this->mandatory = $mandatory;
    }

    public function getDataType(): string
    {
        return $this->dataType;
    }

    public function setDataType(string $dataType): void
    {
        $this->dataType = $dataType;
    }

    public function getUnit(): ?string
    {
        return $this->unit;
    }

    public function setUnit(?string $unit): void
    {
        $this->unit = $unit;
    }

    public function getOrder(): ?int
    {
        return $this->order;
    }

    public function setOrder(?int $order): void
    {
        $this->order = $order;
    }

    public function getFeatureAllowedValues(): ?FeatureAllowedValues
    {
        return $this->featureAllowedValues;
    }

    public function setFeatureAllowedValues(?FeatureAllowedValues $featureAllowedValues): void
    {
        $this->featureAllowedValues = $featureAllowedValues;
    }
}
