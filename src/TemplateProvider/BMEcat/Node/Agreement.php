<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

class Agreement extends AbstractNode
{
    protected string $id = '';

    protected ?DateTime $dateTimeStart = null;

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
}
