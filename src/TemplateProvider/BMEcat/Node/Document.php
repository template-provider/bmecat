<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

use LogicException;

class Document extends AbstractNode
{
    protected string $version = '1.2';

    protected Header $header;

    protected ?NewCatalog $catalog = null;

    protected ?UpdateProducts $updateProducts = null;

    protected ?UpdatePrices $updatePrices = null;

    public function setVersion(string $version): void
    {
        $this->version = $version;
    }

    public function getVersion(): string
    {
        return $this->version;
    }

    public function setHeader(Header $header): void
    {
        $this->header = $header;
    }

    public function getHeader(): Header
    {
        return $this->header;
    }

    public function hasHeader(): bool
    {
        return isset($this->header);
    }

    public function setNewCatalog(NewCatalog $catalog): void
    {
        $this->removeTransaction();
        $this->catalog = $catalog;
    }

    public function getNewCatalog(): NewCatalog
    {
        return $this->catalog ?? throw new LogicException('The document has no new catalog.');
    }

    public function getUpdateProducts(): UpdateProducts
    {
        return $this->updateProducts ?? throw new LogicException('The document has no update of products.');
    }

    public function setUpdateProducts(UpdateProducts $updateProducts): void
    {
        $this->removeTransaction();
        $this->updateProducts = $updateProducts;
    }

    public function getUpdatePrices(): UpdatePrices
    {
        return $this->updatePrices ?? throw new LogicException('The document has no update of prices.');
    }

    public function setUpdatePrices(UpdatePrices $updatePrices): void
    {
        $this->removeTransaction();
        $this->updatePrices = $updatePrices;
    }

    /**
     * @return null|NewCatalog|UpdatePrices|UpdateProducts null as long as none was set
     */
    public function getTransaction(): null|NewCatalog|UpdatePrices|UpdateProducts
    {
        return $this->catalog ?? $this->updateProducts ?? $this->updatePrices;
    }

    /**
     * A document has exactly one transaction.
     */
    private function removeTransaction(): void
    {
        $this->catalog = null;
        $this->updateProducts = null;
        $this->updatePrices = null;
    }
}
