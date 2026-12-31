<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

use JMS\Serializer\Annotation as Serializer;
use TemplateProvider\BMEcat\Type\PartnerIdType;

#[Serializer\XmlRoot('BUYER_ID')]
class BuyerId extends AbstractNode
{
    #[Serializer\Type('string')]
    #[Serializer\XmlAttribute]
    protected ?string $type = null;

    #[Serializer\XmlValue]
    #[Serializer\Type('string')]
    protected ?string $value = null;

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(null|PartnerIdType|string $type): void
    {
        $this->type = $type instanceof PartnerIdType ? $type->value : $type;
    }

    public function getValue(): ?string
    {
        return $this->value;
    }

    public function setValue(?string $value): void
    {
        $this->value = $value;
    }
}
