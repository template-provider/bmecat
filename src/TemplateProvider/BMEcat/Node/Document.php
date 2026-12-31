<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

use JMS\Serializer\Annotation as Serializer;
use LogicException;

#[Serializer\XmlRoot('BMECAT')]
#[Serializer\ExclusionPolicy('all')]
class Document extends AbstractNode
{
    #[Serializer\Expose]
    #[Serializer\XmlAttribute]
    protected string $version = '1.2';

    #[Serializer\Expose]
    #[Serializer\SerializedName('xmlns')]
    #[Serializer\XmlAttribute]
    protected string $namespace = 'http://www.bmecat.org/bmecat/1.2/bmecat_new_catalog';

    #[Serializer\Expose]
    #[Serializer\SerializedName('xmlns:xsi')]
    #[Serializer\XmlAttribute]
    protected string $nullableNamespace = 'http://www.w3.org/2001/XMLSchema-instance';

    #[Serializer\Expose]
    #[Serializer\SerializedName('xsi:noNamespaceSchemaLocation')]
    #[Serializer\XmlAttribute]
    protected string $nullableLocation = 'http://www.w3.org/1999/xhtml.xsd';

    #[Serializer\Expose]
    #[Serializer\Type(Header::class)]
    #[Serializer\SerializedName('HEADER')]
    protected Header $header;

    #[Serializer\Expose]
    #[Serializer\Type(NewCatalog::class)]
    #[Serializer\SerializedName('T_NEW_CATALOG')]
    protected ?NewCatalog $catalog = null;

    #[Serializer\Expose]
    #[Serializer\Type(UpdateProducts::class)]
    #[Serializer\SerializedName('T_UPDATE_PRODUCTS')]
    protected ?UpdateProducts $updateProducts = null;

    #[Serializer\Expose]
    #[Serializer\Type(UpdatePrices::class)]
    #[Serializer\SerializedName('T_UPDATE_PRICES')]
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
        $this->startTransaction('new_catalog');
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
        $this->startTransaction('update_products');
        $this->updateProducts = $updateProducts;
    }

    public function getUpdatePrices(): UpdatePrices
    {
        return $this->updatePrices ?? throw new LogicException('The document has no update of prices.');
    }

    public function setUpdatePrices(UpdatePrices $updatePrices): void
    {
        $this->startTransaction('update_prices');
        $this->updatePrices = $updatePrices;
    }

    /**
     * A document has exactly one transaction, and its namespace says which.
     */
    private function startTransaction(string $name): void
    {
        $this->catalog = null;
        $this->updateProducts = null;
        $this->updatePrices = null;
        $this->namespace = 'http://www.bmecat.org/bmecat/1.2/bmecat_' . $name;
    }
}
