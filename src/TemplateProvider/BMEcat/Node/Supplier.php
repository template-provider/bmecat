<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

use JMS\Serializer\Annotation as Serializer;
use TemplateProvider\BMEcat\Type\AddressType;
use TemplateProvider\BMEcat\Type\PartnerIdType;

#[Serializer\XmlRoot('SUPPLIER')]
class Supplier extends AbstractNode
{
    #[Serializer\Expose]
    #[Serializer\Type(SupplierId::class)]
    #[Serializer\SerializedName('SUPPLIER_ID')]
    protected ?SupplierId $id = null;

    #[Serializer\Expose]
    #[Serializer\Type('string')]
    #[Serializer\SerializedName('SUPPLIER_NAME')]
    protected string $name = '';

    #[Serializer\Expose]
    #[Serializer\Type(Address::class)]
    #[Serializer\SerializedName('ADDRESS')]
    #[Serializer\Accessor(getter: 'serializeAddress')]
    protected ?Address $address = null;

    /** @var null|array<Mime> */
    #[Serializer\Expose]
    #[Serializer\SerializedName('MIME_INFO')]
    #[Serializer\Type('array<' . Mime::class . '>')]
    #[Serializer\XmlList(entry: 'MIME')]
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

    /**
     * @internal the XML needs the type that belongs to this place
     */
    public function serializeAddress(): ?Address
    {
        return $this->address?->as(AddressType::Supplier);
    }
}
