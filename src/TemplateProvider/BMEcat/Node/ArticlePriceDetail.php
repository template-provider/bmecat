<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

use JMS\Serializer\Annotation as Serializer;
use TemplateProvider\BMEcat\Type\DateTimeType;

#[Serializer\XmlRoot('ARTICLE_PRICE_DETAILS')]
class ArticlePriceDetail extends AbstractNode
{
    #[Serializer\Expose]
    #[Serializer\Type(DateTime::class)]
    #[Serializer\SerializedName('DATETIME')]
    #[Serializer\Accessor(getter: 'serializeDateTimeStart')]
    protected ?DateTime $dateTimeStart = null;

    #[Serializer\Expose]
    #[Serializer\Type(DateTime::class)]
    #[Serializer\SerializedName('DATETIME')]
    #[Serializer\Accessor(getter: 'serializeDateTimeEnd')]
    protected ?DateTime $dateTimeEnd = null;

    #[Serializer\Expose]
    #[Serializer\Type('bool')]
    #[Serializer\SerializedName('DAILY_PRICE')]
    #[Serializer\XmlElement(cdata: false)]
    protected ?bool $dailyPrice = null;

    /** @var array<ArticlePrice> */
    #[Serializer\Expose]
    #[Serializer\Type('array<' . ArticlePrice::class . '>')]
    #[Serializer\XmlList(entry: 'ARTICLE_PRICE', inline: true)]
    protected array $prices = [];

    public function getDateTimeStart(): ?DateTime
    {
        return $this->dateTimeStart;
    }

    public function setDateTimeStart(?DateTime $dateTimeStart): void
    {
        $this->dateTimeStart = $dateTimeStart;
    }

    public function getDateTimeEnd(): ?DateTime
    {
        return $this->dateTimeEnd;
    }

    public function setDateTimeEnd(?DateTime $dateTimeEnd): void
    {
        $this->dateTimeEnd = $dateTimeEnd;
    }

    public function getDailyPrice(): ?bool
    {
        return $this->dailyPrice;
    }

    public function setDailyPrice(?bool $dailyPrice): void
    {
        $this->dailyPrice = $dailyPrice;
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
     * @internal the XML needs the type that belongs to this place
     */
    public function serializeDateTimeStart(): ?DateTime
    {
        return $this->dateTimeStart?->as(DateTimeType::ValidStart);
    }

    /**
     * @internal the XML needs the type that belongs to this place
     */
    public function serializeDateTimeEnd(): ?DateTime
    {
        return $this->dateTimeEnd?->as(DateTimeType::ValidEnd);
    }
}
