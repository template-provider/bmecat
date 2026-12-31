<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

use JMS\Serializer\Annotation as Serializer;
use TemplateProvider\BMEcat\Type\DateTimeType;

#[Serializer\XmlRoot('AGREEMENT')]
class Agreement extends AbstractNode
{
    #[Serializer\Expose]
    #[Serializer\Type('string')]
    #[Serializer\SerializedName('AGREEMENT_ID')]
    protected string $id = '';

    #[Serializer\Expose]
    #[Serializer\Type(DateTime::class)]
    #[Serializer\SerializedName('DATETIME')]
    #[Serializer\Accessor(getter: 'serializeDateTimeStart')]
    protected ?DateTime $dateTimeStart = null;

    #[Serializer\Expose]
    #[Serializer\Type(DateTime::class)]
    #[Serializer\SerializedName('DATETIME')]
    #[Serializer\Accessor(getter: 'serializeDateTimeEnd')]
    protected ?DateTime $dateTimeEnd = null;

    public function getId(): string
    {
        return $this->id;
    }

    public function setId(string $id): void
    {
        $this->id = $id;
    }

    public function getDateTimeStart(): ?DateTime
    {
        return $this->dateTimeStart;
    }

    public function setDateTimeStart(?DateTime $dateTimeStart): void
    {
        $this->dateTimeStart = $dateTimeStart;
    }

    public function getDateTimeEnd(): ?DateTime
    {
        return $this->dateTimeEnd;
    }

    public function setDateTimeEnd(?DateTime $dateTimeEnd): void
    {
        $this->dateTimeEnd = $dateTimeEnd;
    }

    /**
     * @internal the XML needs the type that belongs to this place
     */
    public function serializeDateTimeStart(): ?DateTime
    {
        return $this->dateTimeStart?->as(DateTimeType::AgreementStart);
    }

    /**
     * @internal the XML needs the type that belongs to this place
     */
    public function serializeDateTimeEnd(): ?DateTime
    {
        return $this->dateTimeEnd?->as(DateTimeType::AgreementEnd);
    }
}
