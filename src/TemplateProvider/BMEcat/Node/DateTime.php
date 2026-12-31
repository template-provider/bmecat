<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

use DateTimeInterface;
use JMS\Serializer\Annotation as Serializer;
use TemplateProvider\BMEcat\Type\DateTimeType;

#[Serializer\XmlRoot('DATETIME')]
class DateTime extends AbstractNode
{
    #[Serializer\Expose]
    #[Serializer\Type('string')]
    #[Serializer\SerializedName('type')]
    #[Serializer\XmlAttribute]
    protected string $type = 'generation_date';

    #[Serializer\Expose]
    #[Serializer\Type('string')]
    #[Serializer\SerializedName('DATE')]
    protected string $date = '';

    #[Serializer\Expose]
    #[Serializer\Type('string')]
    #[Serializer\SerializedName('TIME')]
    protected ?string $time = null;

    #[Serializer\Expose]
    #[Serializer\Type('string')]
    #[Serializer\SerializedName('TIMEZONE')]
    protected ?string $timezone = null;

    public function setDate(string $date): void
    {
        $this->date = $date;
    }

    public function getDate(): string
    {
        return $this->date;
    }

    public function setTime(?string $time): void
    {
        $this->time = $time;
    }

    public function getTime(): ?string
    {
        return $this->time;
    }

    public function setTimezone(?string $timezone): void
    {
        $this->timezone = $timezone;
    }

    public function getTimezone(): ?string
    {
        return $this->timezone;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function setType(DateTimeType|string $type): void
    {
        $this->type = $type instanceof DateTimeType ? $type->value : $type;
    }

    public static function fromDateTime(DateTimeInterface $dateTime): self
    {
        $node = new self();
        $node->setDate($dateTime->format('Y-m-d'));
        $node->setTime($dateTime->format('H:i:s'));
        $node->setTimezone($dateTime->format('P'));

        return $node;
    }

    /**
     * A copy with another type, unless a type was chosen already.
     *
     * @internal
     */
    public function as(DateTimeType $type): self
    {
        if (DateTimeType::Generation->value !== $this->type) {
            return $this;
        }

        $copy = clone $this;
        $copy->type = $type->value;

        return $copy;
    }
}
