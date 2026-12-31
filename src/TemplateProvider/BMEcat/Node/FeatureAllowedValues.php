<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

use JMS\Serializer\Annotation as Serializer;

#[Serializer\XmlRoot('FT_ALLOWED_VALUES')]
class FeatureAllowedValues extends AbstractNode
{
    /** @var array<AllowedValueIdRef> */
    #[Serializer\Expose]
    #[Serializer\Type('array<' . AllowedValueIdRef::class . '>')]
    #[Serializer\XmlList(entry: 'ALLOWED_VALUE_IDREF', inline: true)]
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
