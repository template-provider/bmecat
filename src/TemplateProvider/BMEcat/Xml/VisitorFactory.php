<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Xml;

use DOMDocument;
use JMS\Serializer\Visitor\Factory\SerializationVisitorFactory;
use JMS\Serializer\XmlSerializationVisitor;

/**
 * @internal
 */
final class VisitorFactory implements SerializationVisitorFactory
{
    private ?XmlSerializationVisitor $last = null;

    public function getVisitor(): Visitor
    {
        return new Visitor($this->last = new XmlSerializationVisitor());
    }

    /**
     * The document that was serialized last. Taking it from here saves parsing the XML again.
     */
    public function takeDocument(): ?DOMDocument
    {
        $document = $this->last?->getDocument();
        $this->last = null;

        return $document;
    }
}
