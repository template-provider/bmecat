<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

class Variants extends AbstractNode
{
    /** @var array<Variant> */
    protected array $variants = [];

    protected int $articleOrder = 0;

    /**
     * @return array<Variant>
     */
    public function getVariants(): array
    {
        return $this->variants;
    }

    /**
     * @param array<Variant> $variants
     */
    public function setVariants(array $variants): void
    {
        $this->variants = $variants;
    }

    public function getArticleOrder(): int
    {
        return $this->articleOrder;
    }

    public function setArticleOrder(int $articleOrder): void
    {
        $this->articleOrder = $articleOrder;
    }
}
