<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

class ClassificationSystemLevelName extends AbstractNode
{
    protected int $level = 1;

    protected string $value = '';

    public function getLevel(): int
    {
        return $this->level;
    }

    public function setLevel(int $level): void
    {
        $this->level = $level;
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
