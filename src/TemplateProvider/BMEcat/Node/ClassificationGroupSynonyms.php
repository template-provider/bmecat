<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

use JMS\Serializer\Annotation as Serializer;

#[Serializer\XmlRoot('CLASSIFICATION_GROUP_SYNONYMS')]
class ClassificationGroupSynonyms extends AbstractNode
{
    /** @var array<Synonym> */
    #[Serializer\Expose]
    #[Serializer\Type('array<' . Synonym::class . '>')]
    #[Serializer\XmlList(entry: 'SYNONYM', inline: true)]
    protected array $synonyms = [];

    /**
     * @return array<Synonym>
     */
    public function getSynonyms(): array
    {
        return $this->synonyms;
    }

    /**
     * @param array<Synonym> $synonyms
     */
    public function setSynonyms(array $synonyms): void
    {
        $this->synonyms = $synonyms;
    }
}
