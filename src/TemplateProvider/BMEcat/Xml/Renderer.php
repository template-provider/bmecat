<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Xml;

use TemplateProvider\BMEcat\Node\NodeInterface;
use TemplateProvider\BMEcat\OutputFormat;

/**
 * Turns nodes into elements in one of the formats.
 *
 * @internal
 */
final readonly class Renderer
{
    private NodeMapper $mapper;

    private StandardForm $standard;

    public function __construct(private OutputFormat $format)
    {
        $this->mapper = new NodeMapper();
        $this->standard = new StandardForm();
    }

    /**
     * @param string $parent the name of the element that the node belongs into
     */
    public function render(NodeInterface $node, string $parent = ''): Element
    {
        $element = $this->mapper->map($node);

        return OutputFormat::Standard === $this->format ? $this->standard->convert($element, $parent) : $element;
    }
}
