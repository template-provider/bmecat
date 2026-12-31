<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

use JMS\Serializer\Annotation as Serializer;

#[Serializer\XmlRoot('ALLOWED_VALUES')]
class AllowedValues extends AbstractNode
{
    /** @var array<AllowedValue> */
    #[Serializer\Expose]
    #[Serializer\Type('array<' . AllowedValue::class . '>')]
    #[Serializer\XmlList(entry: 'ALLOWED_VALUE', inline: true)]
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
