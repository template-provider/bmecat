<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

class FeatureValue extends AbstractNode
{
    protected string $value = '';

    public function getValue(): string
    {
        return $this->value;
    }

    public function setValue(string $value): void
    {
        $this->value = $value;
    }
}
