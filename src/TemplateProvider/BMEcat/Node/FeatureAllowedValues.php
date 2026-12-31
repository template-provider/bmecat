<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

class FeatureAllowedValues extends AbstractNode
{
    /** @var array<AllowedValueIdRef> */
    protected array $allowedValues = [];

    /**
     * @return array<AllowedValueIdRef>
     */
    public function getAllowedValues(): array
    {
        return $this->allowedValues;
    }

    /**
     * @param array<AllowedValueIdRef> $allowedValues
     */
    public function setAllowedValues(array $allowedValues): void
    {
        $this->allowedValues = $allowedValues;
    }
}
