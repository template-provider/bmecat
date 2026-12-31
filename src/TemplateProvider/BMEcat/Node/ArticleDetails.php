<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

class ArticleDetails extends AbstractNode
{
    protected string $descriptionShort;

    protected ?string $descriptionLong = null;

    protected ?string $ean = null;

    protected ?string $supplierAltAid = null;

    /** @var null|array<BuyerAid> */
    protected ?array $buyerAids = null;

    protected ?string $manufacturerAid = null;

    protected ?string $manufacturerName = null;

    protected ?string $manufacturerTypeDescription = null;

    protected ?string $erpGroupBuyer = null;

    protected ?string $erpGroupSupplier = null;

    protected ?float $deliveryTime = null;

    /** @var null|array<SpecialTreatmentClass> */
    protected ?array $specialTreatmentClasses = null;

    /** @var null|array<Keyword> */
    protected ?array $keywords = null;

    protected ?string $remarks = null;

    protected ?string $segment = null;

    protected ?int $articleOrder = null;

    /** @var null|array<ArticleStatus> */
    protected ?array $articleStatus = null;

    public function hasDescriptionShort(): bool
    {
        return isset($this->descriptionShort);
    }

    public function getDescriptionShort(): string
    {
        return $this->descriptionShort;
    }

    public function setDescriptionShort(string $descriptionShort): void
    {
        $this->descriptionShort = $descriptionShort;
    }

    public function getDescriptionLong(): ?string
    {
        return $this->descriptionLong;
    }

    public function setDescriptionLong(?string $descriptionLong): void
    {
        $this->descriptionLong = $descriptionLong;
    }

    public function getEan(): ?string
    {
        return $this->ean;
    }

    public function setEan(?string $ean): void
    {
        $this->ean = $ean;
    }

    public function getSupplierAltAid(): ?string
    {
        return $this->supplierAltAid;
    }

    public function setSupplierAltAid(?string $supplierAltAid): void
    {
        $this->supplierAltAid = $supplierAltAid;
    }

    /**
     * @return null|array<BuyerAid>
     */
    public function getBuyerAids(): ?array
    {
        return $this->buyerAids;
    }

    /**
     * @param null|array<BuyerAid> $buyerAids
     */
    public function setBuyerAids(?array $buyerAids): void
    {
        $this->buyerAids = $buyerAids;
    }

    public function addBuyerAid(BuyerAid $buyerAid): void
    {
        $this->buyerAids[] = $buyerAid;
    }

    public function getManufacturerAid(): ?string
    {
        return $this->manufacturerAid;
    }

    public function setManufacturerAid(?string $manufacturerAid): void
    {
        $this->manufacturerAid = $manufacturerAid;
    }

    public function getManufacturerName(): ?string
    {
        return $this->manufacturerName;
    }

    public function setManufacturerName(?string $manufacturerName): void
    {
        $this->manufacturerName = $manufacturerName;
    }

    public function getManufacturerTypeDescription(): ?string
    {
        return $this->manufacturerTypeDescription;
    }

    public function setManufacturerTypeDescription(?string $manufacturerTypeDescription): void
    {
        $this->manufacturerTypeDescription = $manufacturerTypeDescription;
    }

    public function getErpGroupBuyer(): ?string
    {
        return $this->erpGroupBuyer;
    }

    public function setErpGroupBuyer(?string $erpGroupBuyer): void
    {
        $this->erpGroupBuyer = $erpGroupBuyer;
    }

    public function getErpGroupSupplier(): ?string
    {
        return $this->erpGroupSupplier;
    }

    public function setErpGroupSupplier(?string $erpGroupSupplier): void
    {
        $this->erpGroupSupplier = $erpGroupSupplier;
    }

    public function getDeliveryTime(): ?float
    {
        return $this->deliveryTime;
    }

    public function setDeliveryTime(?float $deliveryTime): void
    {
        $this->deliveryTime = $deliveryTime;
    }

    /**
     * @return null|array<SpecialTreatmentClass>
     */
    public function getSpecialTreatmentClasses(): ?array
    {
        return $this->specialTreatmentClasses;
    }

    /**
     * @param null|array<SpecialTreatmentClass> $specialTreatmentClasses
     */
    public function setSpecialTreatmentClasses(?array $specialTreatmentClasses): void
    {
        $this->specialTreatmentClasses = $specialTreatmentClasses;
    }

    public function addSpecialTreatmentClass(SpecialTreatmentClass $specialTreatmentClass): void
    {
        $this->specialTreatmentClasses[] = $specialTreatmentClass;
    }

    /**
     * @return null|array<Keyword>
     */
    public function getKeywords(): ?array
    {
        return $this->keywords;
    }

    /**
     * @param null|array<Keyword> $keywords
     */
    public function setKeywords(?array $keywords): void
    {
        $this->keywords = $keywords;
    }

    public function addKeyword(Keyword $keyword): void
    {
        $this->keywords[] = $keyword;
    }

    public function getRemarks(): ?string
    {
        return $this->remarks;
    }

    public function setRemarks(?string $remarks): void
    {
        $this->remarks = $remarks;
    }

    public function getSegment(): ?string
    {
        return $this->segment;
    }

    public function setSegment(?string $segment): void
    {
        $this->segment = $segment;
    }

    public function getArticleOrder(): ?int
    {
        return $this->articleOrder;
    }

    public function setArticleOrder(?int $articleOrder): void
    {
        $this->articleOrder = $articleOrder;
    }

    /**
     * @return null|array<ArticleStatus>
     */
    public function getArticleStatus(): ?array
    {
        return $this->articleStatus;
    }

    /**
     * @param null|array<ArticleStatus> $articleStatus
     */
    public function setArticleStatus(?array $articleStatus): void
    {
        $this->articleStatus = $articleStatus;
    }

    public function addArticleStatus(ArticleStatus $articleStatus): void
    {
        $this->articleStatus[] = $articleStatus;
    }
}
