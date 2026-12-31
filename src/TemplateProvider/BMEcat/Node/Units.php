<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

use JMS\Serializer\Annotation as Serializer;

#[Serializer\XmlRoot('UNITS')]
class Units extends AbstractNode
{
    /** @var array<Unit> */
    #[Serializer\Expose]
    #[Serializer\Type('array<' . Unit::class . '>')]
    #[Serializer\XmlList(entry: 'UNIT', inline: true)]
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
