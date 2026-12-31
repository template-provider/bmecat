<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

class ClassificationGroupSynonyms extends AbstractNode
{
    /** @var array<Synonym> */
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
