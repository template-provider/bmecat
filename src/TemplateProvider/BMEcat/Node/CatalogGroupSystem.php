<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

class CatalogGroupSystem extends AbstractNode
{
    protected ?string $groupSystemId = null;

    protected ?string $catalogSystemName = null;

    /** @var array<CatalogStructure> */
    protected array $catalogStructures = [];

    protected ?string $catalogSystemDescription = null;

    public function getGroupSystemId(): ?string
    {
        return $this->groupSystemId;
    }

    public function setGroupSystemId(?string $groupSystemId): void
    {
        $this->groupSystemId = $groupSystemId;
    }

    public function getCatalogSystemName(): ?string
    {
        return $this->catalogSystemName;
    }

    public function setCatalogSystemName(?string $catalogSystemName): void
    {
        $this->catalogSystemName = $catalogSystemName;
    }

    /**
     * @return array<CatalogStructure>
     */
    public function getCatalogStructures(): array
    {
        return $this->catalogStructures;
    }

    /**
     * @param array<CatalogStructure> $catalogStructures
     */
    public function setCatalogStructures(array $catalogStructures): void
    {
        $this->catalogStructures = $catalogStructures;
    }

    public function getCatalogSystemDescription(): ?string
    {
        return $this->catalogSystemDescription;
    }

    public function setCatalogSystemDescription(?string $catalogSystemDescription): void
    {
        $this->catalogSystemDescription = $catalogSystemDescription;
    }
}
