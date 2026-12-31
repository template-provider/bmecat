<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

use JMS\Serializer\Annotation as Serializer;

#[Serializer\XmlRoot('ALLOWED_VALUE_IDREF')]
class AllowedValueIdRef extends AbstractNode
{
    #[Serializer\Expose]
    #[Serializer\Type('int')]
    #[Serializer\XmlAttribute]
    protected ?int $order = null;

    #[Serializer\Type('string')]
    #[Serializer\XmlValue]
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
