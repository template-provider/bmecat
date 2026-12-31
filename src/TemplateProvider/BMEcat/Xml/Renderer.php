<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Xml;

use DOMDocument;
use DOMElement;
use JMS\Serializer\SerializationContext;
use JMS\Serializer\Serializer;
use TemplateProvider\BMEcat\Node\NodeInterface;
use TemplateProvider\BMEcat\OutputFormat;

/**
 * Turns nodes into XML elements.
 *
 * @internal
 */
final readonly class Renderer
{
    /**
     * @param null|VisitorFactory $visitors the one that $serializer uses, or null for a serializer from outside
     */
    public function __construct(private Serializer $serializer, private ?VisitorFactory $visitors) {}

    /**
     * @param string $parent the name of the element that the node belongs into
     */
    public function render(NodeInterface $node, SerializationContext $context, OutputFormat $format, string $parent = ''): DOMElement
    {
        // a context can be used only once
        $context = clone $context;

        if (OutputFormat::Standard === $format) {
            $context->setSerializeNull(false);
        }

        $xml = $this->serializer->serialize($node, 'xml', $context);
        $document = $this->visitors?->takeDocument() ?? $this->parse($xml);
        $element = $document->documentElement;
        \assert($element instanceof DOMElement);

        if (OutputFormat::Standard === $format) {
            (new Normalizer())->normalize($element, $parent);
        } elseif (null !== $element->lookupNamespaceURI('xsi')) {
            $this->removeSecondDeclaration($element);
        }

        return $element;
    }

    /**
     * With null values the serializer declares "xsi" as well, and the same attribute twice is not XML.
     */
    private function removeSecondDeclaration(DOMElement $element): void
    {
        foreach (iterator_to_array($element->attributes) as $attribute) {
            if ('xmlns:xsi' === $attribute->nodeName) {
                $element->removeAttributeNode($attribute);
            }
        }
    }

    private function parse(string $xml): DOMDocument
    {
        \assert('' !== $xml);
        $document = new DOMDocument();
        $document->preserveWhiteSpace = false;
        $document->formatOutput = true;
        $document->loadXML($xml, LIBXML_NONET | LIBXML_PARSEHUGE);

        return $document;
    }
}
