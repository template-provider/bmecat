<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

use TemplateProvider\BMEcat\Type\PriceFlagType;

class PriceFlag extends AbstractNode
{
    protected string $type = '';

    protected bool $value = false;

    public function getType(): string
    {
        return $this->type;
    }

    public function setType(PriceFlagType|string $type): void
    {
        $this->type = $type instanceof PriceFlagType ? $type->value : $type;
    }

    public function isValue(): bool
    {
        return $this->value;
    }

    public function setValue(bool $value): void
    {
        $this->value = $value;
    }
}
