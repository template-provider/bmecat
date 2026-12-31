<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat;

use TemplateProvider\BMEcat\Exception\InvalidDocumentException;
use TemplateProvider\BMEcat\Exception\InvalidNumberException;
use TemplateProvider\BMEcat\Exception\MissingDocumentException;
use TemplateProvider\BMEcat\Node\Document;
use TemplateProvider\BMEcat\Node\NodeInterface;
use TemplateProvider\BMEcat\Validation\Validator;
use TemplateProvider\BMEcat\Validation\Violation;
use TemplateProvider\BMEcat\Xml\ElementWriter;
use TemplateProvider\BMEcat\Xml\Renderer;

class DocumentBuilder
{
    protected ?NodeInterface $document = null;

    // not an argument of the constructor: containers such as that of Magento cannot pass an enum
    private OutputFormat $format = OutputFormat::Standard;

    public static function create(): self
    {
        return new self();
    }

    public function getFormat(): OutputFormat
    {
        return $this->format;
    }

    public function setFormat(OutputFormat $format): self
    {
        $this->format = $format;

        return $this;
    }

    public function setDocument(NodeInterface $document): self
    {
        $this->document = $document;

        return $this;
    }

    public function getDocument(): ?NodeInterface
    {
        return $this->document;
    }

    /**
     * Writes the whole document into one string. For large catalogs there is the CatalogWriter.
     *
     * @throws InvalidNumberException
     * @throws MissingDocumentException
     */
    public function toString(): string
    {
        $document = $this->document();
        $transaction = $document instanceof Document ? $document->getTransaction() : null;

        if ($document instanceof Document && null !== $transaction) {
            $xml = '';

            foreach ((new CatalogStream($this->format))->pieces($document, $transaction) as $piece) {
                $xml .= $piece;
            }

            return $xml;
        }

        $writer = new ElementWriter();
        $writer->write((new Renderer($this->format))->render($document));

        return $writer->take();
    }

    /**
     * Where the document differs from BMEcat 1.2. An empty list means that it is valid.
     *
     * @return list<Violation>
     *
     * @throws InvalidNumberException
     * @throws MissingDocumentException
     */
    public function validate(): array
    {
        return (new Validator())->validate($this->document());
    }

    /**
     * @throws InvalidDocumentException
     * @throws InvalidNumberException
     * @throws MissingDocumentException
     */
    public function assertValid(): void
    {
        $violations = $this->validate();

        if ([] !== $violations) {
            throw new InvalidDocumentException($violations);
        }
    }

    private function document(): NodeInterface
    {
        return $this->document ?? throw new MissingDocumentException('Please call ::setDocument() first.');
    }
}
