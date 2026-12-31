<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

use TemplateProvider\BMEcat\Type\MimePurpose;

class Mime extends AbstractNode
{
    protected ?string $type = null;

    protected string $source = '';

    protected ?string $description = null;

    protected ?string $alternateDescription = null;

    protected ?string $purpose = null;

    protected ?string $order = null;

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(string $type): void
    {
        $this->type = $type;
    }

    public function getSource(): string
    {
        return $this->source;
    }

    public function setSource(string $source): void
    {
        $this->source = $source;
    }

    public function getPurpose(): ?string
    {
        return $this->purpose;
    }

    public function setPurpose(MimePurpose|string $purpose): void
    {
        $this->purpose = $purpose instanceof MimePurpose ? $purpose->value : $purpose;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): void
    {
        $this->description = $description;
    }

    public function getAlternateDescription(): ?string
    {
        return $this->alternateDescription;
    }

    public function setAlternateDescription(?string $alternateDescription): void
    {
        $this->alternateDescription = $alternateDescription;
    }

    public function getOrder(): ?string
    {
        return $this->order;
    }

    public function setOrder(?string $order): void
    {
        $this->order = $order;
    }
}
