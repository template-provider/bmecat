<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

use JMS\Serializer\Annotation as Serializer;

#[Serializer\XmlRoot('ARTICLE')]
class UpdatePricesArticle extends AbstractNode
{
    #[Serializer\Expose]
    #[Serializer\Type('string')]
    #[Serializer\SerializedName('SUPPLIER_AID')]
    protected string $id;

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

    public function getId(): string
    {
        return $this->id;
    }

    public function setId(string $id): void
    {
        $this->id = $id;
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

    public function addPrice(ArticlePrice $price): void
    {
        $this->prices[] = $price;
    }
}
