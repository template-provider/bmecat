<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

class ArticlePriceDetail extends AbstractNode
{
    protected ?DateTime $dateTimeStart = null;

    protected ?DateTime $dateTimeEnd = null;

    protected ?bool $dailyPrice = null;

    /** @var array<ArticlePrice> */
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
}
