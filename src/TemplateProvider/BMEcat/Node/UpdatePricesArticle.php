<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

class UpdatePricesArticle extends AbstractNode
{
    protected string $id;

    /** @var array<ArticlePrice> */
    protected array $prices = [];

    /** @var null|array<ArticlePriceDetail> */
    protected ?array $priceDetails = null;

    public function hasId(): bool
    {
        return isset($this->id);
    }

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
