<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

use JMS\Serializer\Annotation as Serializer;
use TemplateProvider\BMEcat\Type\ArticleStatusType;

#[Serializer\XmlRoot('ARTICLE_STATUS')]
class ArticleStatus extends AbstractNode
{
    #[Serializer\Type('string')]
    #[Serializer\XmlAttribute]
    protected string $type = 'others';

    #[Serializer\XmlValue]
    #[Serializer\Type('string')]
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
