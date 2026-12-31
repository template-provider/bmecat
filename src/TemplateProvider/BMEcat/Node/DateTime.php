<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

use DateTimeInterface;
use TemplateProvider\BMEcat\Type\DateTimeType;

class DateTime extends AbstractNode
{
    protected string $type = 'generation_date';

    protected string $date = '';

    protected ?string $time = null;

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

    /**
     * Sets date, time and timezone.
     */
    public function setDateTime(DateTimeInterface $dateTime): void
    {
        $this->date = $dateTime->format('Y-m-d');
        $this->time = $dateTime->format('H:i:s');
        $this->timezone = $dateTime->format('P');
    }
}
