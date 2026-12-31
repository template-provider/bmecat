<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

use TemplateProvider\BMEcat\Type\PartnerIdType;

class BuyerId extends AbstractNode
{
    protected ?string $type = null;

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
