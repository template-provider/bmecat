<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat;

use JMS\Serializer\SerializationContext;
use JMS\Serializer\Serializer;
use JMS\Serializer\SerializerBuilder;
use TemplateProvider\BMEcat\Exception\InvalidDocumentException;
use TemplateProvider\BMEcat\Exception\MissingDocumentException;
use TemplateProvider\BMEcat\Node\NodeInterface;
use TemplateProvider\BMEcat\Validation\Validator;
use TemplateProvider\BMEcat\Validation\Violation;
use TemplateProvider\BMEcat\Xml\AlternativesStrategy;
use TemplateProvider\BMEcat\Xml\Renderer;
use TemplateProvider\BMEcat\Xml\VisitorFactory;

class DocumentBuilder
{
    protected Serializer $serializer;

    protected SerializationContext $context;

    protected ?NodeInterface $document = null;

    // not an argument of the constructor: containers such as that of Magento cannot pass an enum
    private OutputFormat $format = OutputFormat::Standard;

    private readonly Renderer $renderer;

    /**
     * @param null|Serializer $serializer your own one writes texts and numbers without the checks of this library
     */
    public function __construct(
        ?Serializer $serializer = null,
        ?SerializationContext $context = null,
    ) {
        $visitors = null;

        if (!$serializer instanceof Serializer) {
            $visitors = new VisitorFactory();
            $serializer = SerializerBuilder::create()
                ->addDefaultSerializationVisitors()
                ->setSerializationVisitor('xml', $visitors)
                ->build();
        }

        $this->serializer = $serializer;
        $this->context = $context ?? SerializationContext::create();
        $this->context->addExclusionStrategy(new AlternativesStrategy());
        $this->renderer = new Renderer($serializer, $visitors);
    }

    public static function create(?Serializer $serializer = null, OutputFormat $format = OutputFormat::Standard): self
    {
        return (new self($serializer))->setFormat($format);
    }

    public function getSerializer(): Serializer
    {
        return $this->serializer;
    }

    public function getContext(): SerializationContext
    {
        return $this->context;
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
     * @throws MissingDocumentException
     */
    public function toString(): string
    {
        return (string) $this->renderer->render($this->document(), $this->context, $this->format)->ownerDocument?->saveXML();
    }

    /**
     * Where the document differs from BMEcat 1.2. An empty list means that it is valid.
     *
     * @return list<Violation>
     *
     * @throws MissingDocumentException
     */
    public function validate(): array
    {
        return (new Validator())->validate($this->renderer->render($this->document(), $this->context, OutputFormat::Standard));
    }

    /**
     * @throws InvalidDocumentException
     * @throws MissingDocumentException
     */
    public function assertValid(): void
    {
        $violations = $this->validate();

        if ([] !== $violations) {
            throw new InvalidDocumentException($violations);
        }
    }

    /**
     * @internal for the CatalogWriter
     */
    public function getRenderer(): Renderer
    {
        return $this->renderer;
    }

    private function document(): NodeInterface
    {
        return $this->document ?? throw new MissingDocumentException('Please call ::setDocument() first.');
    }
}
