<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

class Buyer extends AbstractNode
{
    protected ?BuyerId $id = null;

    protected string $name = '';

    protected ?Address $address = null;

    public function getId(): ?BuyerId
    {
        return $this->id;
    }

    public function setId(?BuyerId $id): void
    {
        $this->id = $id;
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
}
