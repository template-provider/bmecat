<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

class Catalog extends AbstractNode
{
    protected string $id = '';

    protected string $version = '';

    protected string $language = '';

    protected ?string $name = null;

    protected ?DateTime $dateTime = null;

    /** @var null|array<Territory> */
    protected ?array $territories = null;

    protected ?string $currency = null;

    protected ?string $mimeRoot = null;

    protected ?PriceFlag $priceFlag = null;

    public function getId(): string
    {
        return $this->id;
    }

    public function setId(string $id): void
    {
        $this->id = $id;
    }

    public function getVersion(): string
    {
        return $this->version;
    }

    public function setVersion(string $version): void
    {
        $this->version = $version;
    }

    public function getLanguage(): string
    {
        return $this->language;
    }

    public function setLanguage(string $language): void
    {
        $this->language = $language;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getDateTime(): ?DateTime
    {
        return $this->dateTime;
    }

    public function setDateTime(?DateTime $dateTime): void
    {
        $this->dateTime = $dateTime;
    }

    /**
     * @return null|array<Territory>
     */
    public function getTerritories(): ?array
    {
        return $this->territories;
    }

    /**
     * @param null|array<Territory> $territories
     */
    public function setTerritories(?array $territories): void
    {
        $this->territories = $territories;
    }

    public function getCurrency(): ?string
    {
        return $this->currency;
    }

    public function setCurrency(?string $currency): void
    {
        $this->currency = $currency;
    }

    public function getMimeRoot(): ?string
    {
        return $this->mimeRoot;
    }

    public function setMimeRoot(?string $mimeRoot): void
    {
        $this->mimeRoot = $mimeRoot;
    }

    public function getPriceFlag(): ?PriceFlag
    {
        return $this->priceFlag;
    }

    public function setPriceFlag(?PriceFlag $priceFlag): void
    {
        $this->priceFlag = $priceFlag;
    }
}
