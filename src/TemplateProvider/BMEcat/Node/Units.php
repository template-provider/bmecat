<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

class Units extends AbstractNode
{
    /** @var array<Unit> */
    protected array $units = [];

    /**
     * @return array<Unit>
     */
    public function getUnits(): array
    {
        return $this->units;
    }

    /**
     * @param array<Unit> $units
     */
    public function setUnits(array $units): void
    {
        $this->units = $units;
    }
}
