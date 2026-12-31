<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

use TemplateProvider\BMEcat\Type\AddressType;

class Address extends AbstractNode
{
    protected ?string $type = 'buyer';

    protected ?string $name = null;

    protected ?string $name2 = null;

    protected ?string $name3 = null;

    protected ?string $contact = null;

    protected ?string $street = null;

    protected ?string $zip = null;

    protected ?string $boxno = null;

    protected ?string $zipbox = null;

    protected ?string $city = null;

    protected ?string $state = null;

    protected ?string $country = null;

    protected ?string $phone = null;

    protected ?string $fax = null;

    protected ?string $email = null;

    protected ?string $publicKey = null;

    protected ?string $url = null;

    protected ?string $addressRemarks = null;

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(null|AddressType|string $type): void
    {
        $this->type = $type instanceof AddressType ? $type->value : $type;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getName2(): ?string
    {
        return $this->name2;
    }

    public function setName2(?string $name2): void
    {
        $this->name2 = $name2;
    }

    public function getName3(): ?string
    {
        return $this->name3;
    }

    public function setName3(?string $name3): void
    {
        $this->name3 = $name3;
    }

    public function getContact(): ?string
    {
        return $this->contact;
    }

    public function setContact(?string $contact): void
    {
        $this->contact = $contact;
    }

    public function getStreet(): ?string
    {
        return $this->street;
    }

    public function setStreet(?string $street): void
    {
        $this->street = $street;
    }

    public function getZip(): ?string
    {
        return $this->zip;
    }

    public function setZip(?string $zip): void
    {
        $this->zip = $zip;
    }

    public function getBoxno(): ?string
    {
        return $this->boxno;
    }

    public function setBoxno(?string $boxno): void
    {
        $this->boxno = $boxno;
    }

    public function getZipbox(): ?string
    {
        return $this->zipbox;
    }

    public function setZipbox(?string $zipbox): void
    {
        $this->zipbox = $zipbox;
    }

    public function getCity(): ?string
    {
        return $this->city;
    }

    public function setCity(?string $city): void
    {
        $this->city = $city;
    }

    public function getState(): ?string
    {
        return $this->state;
    }

    public function setState(?string $state): void
    {
        $this->state = $state;
    }

    public function getCountry(): ?string
    {
        return $this->country;
    }

    public function setCountry(?string $country): void
    {
        $this->country = $country;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPhone(?string $phone): void
    {
        $this->phone = $phone;
    }

    public function getFax(): ?string
    {
        return $this->fax;
    }

    public function setFax(?string $fax): void
    {
        $this->fax = $fax;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): void
    {
        $this->email = $email;
    }

    public function getPublicKey(): ?string
    {
        return $this->publicKey;
    }

    public function setPublicKey(?string $publicKey): void
    {
        $this->publicKey = $publicKey;
    }

    public function getUrl(): ?string
    {
        return $this->url;
    }

    public function setUrl(?string $url): void
    {
        $this->url = $url;
    }

    public function getAddressRemarks(): ?string
    {
        return $this->addressRemarks;
    }

    public function setAddressRemarks(?string $addressRemarks): void
    {
        $this->addressRemarks = $addressRemarks;
    }
}
