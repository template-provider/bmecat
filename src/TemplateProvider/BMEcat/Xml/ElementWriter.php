<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Xml;

use TemplateProvider\BMEcat\Exception\WriteException;
use XMLWriter;

/**
 * Writes elements as an indented XML document into the memory, from where take() fetches them piece by piece.
 *
 * XMLWriter reports errors with "false" only, and it would write an incomplete document without a word.
 *
 * @internal
 */
final class ElementWriter
{
    private int $open = 0;

    public function __construct(private readonly XMLWriter $xml = new XMLWriter())
    {
        $this->check($xml->openMemory() && $xml->setIndent(true) && $xml->setIndentString('  ') && $xml->startDocument('1.0', 'UTF-8'));
    }

    public function write(Element $element): void
    {
        $this->open($element);

        foreach ($element->children() as $child) {
            $this->write($child);
        }

        if (\is_string($element->content)) {
            $this->check($element->isCdata ? $this->xml->writeCdata($this->cdata($element->content)) : $this->xml->text($element->content));
        }

        $this->close();
    }

    /**
     * Writes the start of an element, without its content.
     */
    public function open(Element $element): void
    {
        $this->check($this->xml->startElement($element->name));

        foreach ($element->attributes as $name => $value) {
            $this->check($this->xml->writeAttribute($name, $value));
        }

        ++$this->open;
    }

    public function close(): void
    {
        $this->check($this->xml->endElement());
        --$this->open;
    }

    /**
     * Ends the document. Without this, the end of it could be missing.
     */
    public function finish(): void
    {
        $this->check(0 === $this->open && $this->xml->endDocument());
    }

    /**
     * What was written since the last call.
     */
    public function take(): string
    {
        return $this->xml->outputMemory();
    }

    /**
     * The end of a CDATA section within a text is spread over two sections.
     */
    private function cdata(string $text): string
    {
        return str_replace(']]>', ']]]]><![CDATA[>', $text);
    }

    private function check(bool $isWritten): void
    {
        if (!$isWritten) {
            throw new WriteException('XMLWriter could not write the catalog.');
        }
    }
}
