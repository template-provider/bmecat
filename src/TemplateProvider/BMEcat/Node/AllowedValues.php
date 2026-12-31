<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

class AllowedValues extends AbstractNode
{
    /** @var array<AllowedValue> */
    protected array $allowedValues = [];

    /**
     * @return array<AllowedValue>
     */
    public function getAllowedValues(): array
    {
        return $this->allowedValues;
    }

    /**
     * @param array<AllowedValue> $allowedValues
     */
    public function setAllowedValues(array $allowedValues): void
    {
        $this->allowedValues = $allowedValues;
    }
}
