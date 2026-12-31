<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

use JMS\Serializer\Annotation as Serializer;
use TemplateProvider\BMEcat\Type\PriceFlagType;

#[Serializer\XmlRoot('PRICE_FLAG')]
class PriceFlag extends AbstractNode
{
    #[Serializer\Expose]
    #[Serializer\Type('string')]
    #[Serializer\SerializedName('type')]
    #[Serializer\XmlAttribute]
    protected string $type = '';

    #[Serializer\XmlValue]
    #[Serializer\Type('bool')]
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
