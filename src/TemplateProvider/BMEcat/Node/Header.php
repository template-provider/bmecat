<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

class Header extends AbstractNode
{
    protected ?string $generatorInfo = null;

    protected Catalog $catalog;

    protected Supplier $supplier;

    protected ?Buyer $buyer = null;

    /** @var null|array<Agreement> */
    protected ?array $agreements = null;

    public function getBuyer(): ?Buyer
    {
        return $this->buyer;
    }

    public function setBuyer(?Buyer $buyer): void
    {
        $this->buyer = $buyer;
    }

    /**
     * @return array<Agreement>
     */
    public function getAgreements(): array
    {
        return $this->agreements ?? [];
    }

    /**
     * @param array<Agreement> $agreements
     */
    public function setAgreements(array $agreements): void
    {
        $this->agreements = $agreements;
    }

    public function setGeneratorInfo(string $generatorInfo): void
    {
        $this->generatorInfo = $generatorInfo;
    }

    public function getGeneratorInfo(): ?string
    {
        return $this->generatorInfo;
    }

    public function setCatalog(Catalog $catalog): void
    {
        $this->catalog = $catalog;
    }

    public function hasCatalog(): bool
    {
        return isset($this->catalog);
    }

    public function hasSupplier(): bool
    {
        return isset($this->supplier);
    }

    public function getCatalog(): Catalog
    {
        return $this->catalog;
    }

    public function setSupplier(Supplier $supplier): void
    {
        $this->supplier = $supplier;
    }

    public function getSupplier(): Supplier
    {
        return $this->supplier;
    }
}
