<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

class ArticleFeature extends AbstractNode
{
    protected string $name = '';

    protected ?string $variants = null;

    protected ?Variants $variantList = null;

    /** @var null|array<FeatureValue> */
    protected ?array $value = null;

    protected ?string $unit = null;

    protected ?string $order = null;

    protected ?string $description = null;

    protected ?string $valueDetails = null;

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getVariants(): ?string
    {
        return $this->variants;
    }

    /**
     * @deprecated VARIANTS cannot be a text in BMEcat, use setVariantList()
     */
    public function setVariants(?string $variants): void
    {
        $this->variants = $variants;
    }

    /**
     * @return null|array<FeatureValue>
     */
    public function getValue(): ?array
    {
        return $this->value;
    }

    /**
     * @param null|array<FeatureValue> $value
     */
    public function setValue(?array $value): void
    {
        $this->value = $value;
    }

    public function getUnit(): ?string
    {
        return $this->unit;
    }

    public function setUnit(?string $unit): void
    {
        $this->unit = $unit;
    }

    public function getOrder(): ?string
    {
        return $this->order;
    }

    public function setOrder(?string $order): void
    {
        $this->order = $order;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): void
    {
        $this->description = $description;
    }

    public function getValueDetails(): ?string
    {
        return $this->valueDetails;
    }

    public function setValueDetails(?string $valueDetails): void
    {
        $this->valueDetails = $valueDetails;
    }

    public function getVariantList(): ?Variants
    {
        return $this->variantList;
    }

    /**
     * Variants take the place of the value: when both are set, the value is not written.
     */
    public function setVariantList(?Variants $variantList): void
    {
        $this->variantList = $variantList;
    }
}
