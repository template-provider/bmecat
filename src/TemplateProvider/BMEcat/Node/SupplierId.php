<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

class SupplierId extends AbstractNode
{
    protected ?string $type = null;

    protected string $value;

    public function __construct(string $value, ?string $type = null)
    {
        $this->value = $value;
        $this->type = $type;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function getValue(): string
    {
        return $this->value;
    }
}
