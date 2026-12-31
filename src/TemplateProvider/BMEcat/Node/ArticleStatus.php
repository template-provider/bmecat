<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

use TemplateProvider\BMEcat\Type\ArticleStatusType;

class ArticleStatus extends AbstractNode
{
    protected string $type = 'others';

    protected string $value = '';

    public function getType(): string
    {
        return $this->type;
    }

    public function setType(ArticleStatusType|string $type): void
    {
        $this->type = $type instanceof ArticleStatusType ? $type->value : $type;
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
