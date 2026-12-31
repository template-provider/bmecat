<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

use JMS\Serializer\Annotation as Serializer;
use TemplateProvider\BMEcat\Type\UpdateMode;

#[Serializer\XmlRoot('ARTICLE')]
class UpdateProductsArticle extends AbstractNode
{
    #[Serializer\Type('string')]
    #[Serializer\XmlAttribute]
    protected string $mode = 'update';

    #[Serializer\Expose]
    #[Serializer\Type('string')]
    #[Serializer\SerializedName('SUPPLIER_AID')]
    protected string $id;

    #[Serializer\Expose]
    #[Serializer\SerializedName('ARTICLE_DETAILS')]
    #[Serializer\Type(ArticleDetails::class)]
    protected ArticleDetails $detail;

    /** @var null|array<ArticleFeatures> */
    #[Serializer\Expose]
    #[Serializer\Type('array<' . ArticleFeatures::class . '>')]
    #[Serializer\XmlList(entry: 'ARTICLE_FEATURES', inline: true)]
    protected ?array $features = null;

    #[Serializer\Expose]
    #[Serializer\SerializedName('ARTICLE_ORDER_DETAILS')]
    #[Serializer\Type(ArticleOrderDetails::class)]
    protected ArticleOrderDetails $orderDetails;

    /** @var array<ArticlePrice> */
    #[Serializer\Expose]
    #[Serializer\SerializedName('ARTICLE_PRICE_DETAILS')]
    #[Serializer\Type('array<' . ArticlePrice::class . '>')]
    #[Serializer\XmlList(entry: 'ARTICLE_PRICE')]
    protected array $prices = [];

    /** @var null|array<ArticlePriceDetail> */
    #[Serializer\Expose]
    #[Serializer\Type('array<' . ArticlePriceDetail::class . '>')]
    #[Serializer\XmlList(entry: 'ARTICLE_PRICE_DETAILS', inline: true)]
    protected ?array $priceDetails = null;

    /** @var null|array<Mime> */
    #[Serializer\Expose]
    #[Serializer\SerializedName('MIME_INFO')]
    #[Serializer\Type('array<' . Mime::class . '>')]
    #[Serializer\XmlList(entry: 'MIME')]
    protected ?array $mimes = null;

    /** @var null|array<ArticleReference> */
    #[Serializer\Expose]
    #[Serializer\Type('array<' . ArticleReference::class . '>')]
    #[Serializer\XmlList(entry: 'ARTICLE_REFERENCE', inline: true)]
    protected ?array $articleReferences = null;

    public function getId(): string
    {
        return $this->id;
    }

    public function setId(string $id): void
    {
        $this->id = $id;
    }

    public function getDetail(): ArticleDetails
    {
        return $this->detail;
    }

    public function setDetail(ArticleDetails $detail): void
    {
        $this->detail = $detail;
    }

    /**
     * @return null|array<ArticleFeatures>
     */
    public function getFeatures(): ?array
    {
        return $this->features;
    }

    /**
     * @param null|array<ArticleFeatures> $features
     */
    public function setFeatures(?array $features): void
    {
        $this->features = $features;
    }

    public function getOrderDetails(): ArticleOrderDetails
    {
        return $this->orderDetails;
    }

    public function setOrderDetails(ArticleOrderDetails $orderDetails): void
    {
        $this->orderDetails = $orderDetails;
    }

    /**
     * @return array<ArticlePrice>
     */
    public function getPrices(): array
    {
        return $this->prices;
    }

    /**
     * @param array<ArticlePrice> $prices
     */
    public function setPrices(array $prices): void
    {
        $this->prices = $prices;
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
     * @return null|array<ArticleReference>
     */
    public function getArticleReferences(): ?array
    {
        return $this->articleReferences;
    }

    /**
     * @param null|array<ArticleReference> $articleReferences
     */
    public function setArticleReferences(?array $articleReferences): void
    {
        $this->articleReferences = $articleReferences;
    }

    /**
     * @return null|array<ArticlePriceDetail>
     */
    public function getPriceDetails(): ?array
    {
        return $this->priceDetails;
    }

    /**
     * @param null|array<ArticlePriceDetail> $priceDetails
     */
    public function setPriceDetails(?array $priceDetails): void
    {
        $this->priceDetails = $priceDetails;
    }

    /**
     * Prices for a period or for a day, next to those of addPrice() which always apply.
     */
    public function addPriceDetail(ArticlePriceDetail $priceDetail): void
    {
        $this->priceDetails[] = $priceDetail;
    }

    public function getMode(): string
    {
        return $this->mode;
    }

    public function setMode(string|UpdateMode $mode): void
    {
        $this->mode = $mode instanceof UpdateMode ? $mode->value : $mode;
    }

    public function addPrice(ArticlePrice $price): void
    {
        $this->prices[] = $price;
    }
}
