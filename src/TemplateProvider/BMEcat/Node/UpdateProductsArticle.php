<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

use TemplateProvider\BMEcat\Type\UpdateMode;

class UpdateProductsArticle extends AbstractNode
{
    protected string $mode = 'update';

    protected string $id;

    protected ArticleDetails $detail;

    /** @var null|array<ArticleFeatures> */
    protected ?array $features = null;

    protected ArticleOrderDetails $orderDetails;

    /** @var array<ArticlePrice> */
    protected array $prices = [];

    /** @var null|array<ArticlePriceDetail> */
    protected ?array $priceDetails = null;

    /** @var null|array<Mime> */
    protected ?array $mimes = null;

    /** @var null|array<ArticleReference> */
    protected ?array $articleReferences = null;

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

    public function hasDetail(): bool
    {
        return isset($this->detail);
    }

    public function hasOrderDetails(): bool
    {
        return isset($this->orderDetails);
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
