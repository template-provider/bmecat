<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

use JMS\Serializer\Annotation as Serializer;
use TemplateProvider\BMEcat\Type\GroupType;

#[Serializer\XmlRoot('CATALOG_STRUCTURE')]
class CatalogStructure extends AbstractNode
{
    #[Serializer\Type('string')]
    #[Serializer\XmlAttribute]
    protected string $type = 'root';

    #[Serializer\Expose]
    #[Serializer\Type('string')]
    #[Serializer\SerializedName('GROUP_ID')]
    protected string $groupId = '';

    #[Serializer\Expose]
    #[Serializer\Type('string')]
    #[Serializer\SerializedName('GROUP_NAME')]
    protected string $groupName = '';

    #[Serializer\Expose]
    #[Serializer\Type('string')]
    #[Serializer\SerializedName('GROUP_DESCRIPTION')]
    protected ?string $groupDescription = null;

    #[Serializer\Expose]
    #[Serializer\Type('string')]
    #[Serializer\SerializedName('PARENT_ID')]
    protected string $parentId = '';

    #[Serializer\Expose]
    #[Serializer\Type('string')]
    #[Serializer\SerializedName('GROUP_ORDER')]
    protected ?string $groupOrder = null;

    /** @var null|array<Mime> */
    #[Serializer\Expose]
    #[Serializer\SerializedName('MIME_INFO')]
    #[Serializer\Type('array<' . Mime::class . '>')]
    #[Serializer\XmlList(entry: 'MIME')]
    protected ?array $mimes = null;

    /** @var null|array<Keyword> */
    #[Serializer\Expose]
    #[Serializer\Type('array<' . Keyword::class . '>')]
    #[Serializer\XmlList(entry: 'KEYWORD', inline: true)]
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
