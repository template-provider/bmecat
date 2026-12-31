<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

use JMS\Serializer\Annotation as Serializer;

#[Serializer\XmlRoot('T_UPDATE_PRICES')]
class UpdatePrices extends AbstractNode
{
    #[Serializer\Expose]
    #[Serializer\Type('int')]
    #[Serializer\SerializedName('prev_version')]
    #[Serializer\XmlAttribute]
    protected int $previousVersion = 0;

    /** @var null|array<UpdatePricesArticle> */
    #[Serializer\Expose]
    #[Serializer\Type('array<' . UpdatePricesArticle::class . '>')]
    #[Serializer\XmlList(entry: 'ARTICLE', inline: true)]
    protected ?array $articles = null;

    /**
     * @deprecated use getPreviousVersion()
     */
    public function getType(): int
    {
        return $this->previousVersion;
    }

    /**
     * @deprecated use setPreviousVersion()
     */
    public function setType(int $type): void
    {
        $this->previousVersion = $type;
    }

    /**
     * @return null|array<UpdatePricesArticle>
     */
    public function getArticles(): ?array
    {
        return $this->articles;
    }

    /**
     * @param null|array<UpdatePricesArticle> $articles
     */
    public function setArticles(?array $articles): void
    {
        $this->articles = $articles;
    }

    public function getPreviousVersion(): int
    {
        return $this->previousVersion;
    }

    /**
     * The number of the transaction before this one, 0 after a new catalog.
     */
    public function setPreviousVersion(int $previousVersion): void
    {
        $this->previousVersion = $previousVersion;
    }

    public function addArticle(UpdatePricesArticle $article): void
    {
        $this->articles[] = $article;
    }
}
