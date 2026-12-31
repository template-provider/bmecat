<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

use TemplateProvider\BMEcat\Type\FeatureTemplateType;

class FeatureTemplate extends AbstractNode
{
    protected ?string $type = 'defaults';

    protected string $name = '';

    protected ?string $unit = null;

    protected ?int $order = null;

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(null|FeatureTemplateType|string $type): void
    {
        $this->type = $type instanceof FeatureTemplateType ? $type->value : $type;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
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
}
