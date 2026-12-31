<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

class Variant extends AbstractNode
{
    protected string $value;

    protected string $supplierAidSupplement = '';

    public function hasValue(): bool
    {
        return isset($this->value);
    }

    public function getValue(): string
    {
        return $this->value;
    }

    public function setValue(string $value): void
    {
        $this->value = $value;
    }

    public function getSupplierAidSupplement(): string
    {
        return $this->supplierAidSupplement;
    }

    public function setSupplierAidSupplement(string $supplierAidSupplement): void
    {
        $this->supplierAidSupplement = $supplierAidSupplement;
    }
}
