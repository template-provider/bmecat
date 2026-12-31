<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

use TemplateProvider\BMEcat\Type\PartnerIdType;

class Supplier extends AbstractNode
{
    protected ?SupplierId $id = null;

    protected string $name = '';

    protected ?Address $address = null;

    /** @var null|array<Mime> */
    protected ?array $mimes = null;

    public function getId(): ?string
    {
        return $this->id?->getValue();
    }

    /**
     * @param null|PartnerIdType|string $type the standard requires it: who gave the number, or a type of your own
     */
    public function setId(?string $id, null|PartnerIdType|string $type = null): void
    {
        $this->id = null === $id ? null : new SupplierId($id, $type instanceof PartnerIdType ? $type->value : $type);
    }

    public function getIdType(): ?string
    {
        return $this->id?->getType();
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getAddress(): ?Address
    {
        return $this->address;
    }

    public function setAddress(?Address $address): void
    {
        $this->address = $address;
    }

    /**
     * @return null|array<Mime>
     */
    public function getMimes(): ?array
    {
        return $this->mimes;
    }

    /**
     * @param null|array<Mime> $mimes
     */
    public function setMimes(?array $mimes): void
    {
        $this->mimes = $mimes;
    }
}
