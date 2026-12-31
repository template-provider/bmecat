<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

use TemplateProvider\BMEcat\Type\GroupType;

class CatalogStructure extends AbstractNode
{
    protected string $type = 'root';

    protected string $groupId = '';

    protected string $groupName = '';

    protected ?string $groupDescription = null;

    protected string $parentId = '';

    protected ?string $groupOrder = null;

    /** @var null|array<Mime> */
    protected ?array $mimes = null;

    /** @var null|array<Keyword> */
    protected ?array $keywords = null;

    public function getType(): string
    {
        return $this->type;
    }

    public function setType(GroupType|string $type): void
    {
        $this->type = $type instanceof GroupType ? $type->value : $type;
    }

    public function getGroupId(): string
    {
        return $this->groupId;
    }

    public function setGroupId(string $groupId): void
    {
        $this->groupId = $groupId;
    }

    public function getGroupName(): string
    {
        return $this->groupName;
    }

    public function setGroupName(string $groupName): void
    {
        $this->groupName = $groupName;
    }

    public function getGroupDescription(): ?string
    {
        return $this->groupDescription;
    }

    public function setGroupDescription(?string $groupDescription): void
    {
        $this->groupDescription = $groupDescription;
    }

    public function getParentId(): string
    {
        return $this->parentId;
    }

    public function setParentId(string $parentId): void
    {
        $this->parentId = $parentId;
    }

    public function getGroupOrder(): ?string
    {
        return $this->groupOrder;
    }

    public function setGroupOrder(?string $groupOrder): void
    {
        $this->groupOrder = $groupOrder;
    }

    /**
     * @return null|array<Mime>
     */
    public function getMimes(): ?array
    {
        return $this->mimes;
    }

    /**
     * @param null|array<Mime> $mimes
     */
    public function setMimes(?array $mimes): void
    {
        $this->mimes = $mimes;
    }

    /**
     * @return null|array<Keyword>
     */
    public function getKeywords(): ?array
    {
        return $this->keywords;
    }

    /**
     * @param null|array<Keyword> $keywords
     */
    public function setKeywords(?array $keywords): void
    {
        $this->keywords = $keywords;
    }
}
