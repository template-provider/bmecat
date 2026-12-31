<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

class AllowedValueIdRef extends AbstractNode
{
    protected ?int $order = null;

    protected string $value = '';

    public function getOrder(): ?int
    {
        return $this->order;
    }

    public function setOrder(?int $order): void
    {
        $this->order = $order;
    }

    public function getValue(): string
    {
        return $this->value;
    }

    public function setValue(string $value): void
    {
        $this->value = $value;
    }
}
