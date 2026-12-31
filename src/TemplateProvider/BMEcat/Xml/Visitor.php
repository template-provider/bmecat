<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Xml;

use DOMText;
use JMS\Serializer\GraphNavigatorInterface;
use JMS\Serializer\Metadata\ClassMetadata;
use JMS\Serializer\Metadata\PropertyMetadata;
use JMS\Serializer\Visitor\SerializationVisitorInterface;
use TemplateProvider\BMEcat\Exception\InvalidNumberException;

/**
 * The visitor of the serializer, made safe for the texts and numbers of a real catalog.
 *
 * @internal
 */
final readonly class Visitor implements SerializationVisitorInterface
{
    public function __construct(private SerializationVisitorInterface $visitor) {}

    /**
     * Without this, one control character makes the whole file unreadable, and a null byte cuts off the text after it.
     *
     * @param array{name: string, params: array<mixed>} $type
     */
    public function visitString(string $data, array $type): mixed
    {
        $data = preg_replace('/[^\x{9}\x{A}\x{D}\x{20}-\x{D7FF}\x{E000}-\x{FFFD}\x{10000}-\x{10FFFF}]/u', '', mb_scrub($data, 'UTF-8'));

        return $this->visitor->visitString((string) $data, $type);
    }

    /**
     * A decimal number has no exponent.
     *
     * @param array{name: string, params: array<mixed>} $type
     */
    public function visitDouble(float $data, array $type): mixed
    {
        if (!is_finite($data)) {
            throw new InvalidNumberException('The number ' . var_export($data, true) . ' cannot be written into a catalog.');
        }

        $node = $this->visitor->visitDouble($data, $type);

        if ($node instanceof DOMText && str_contains($node->data, 'E')) {
            // as many digits as PHP shows by default
            $decimals = max(1, 13 - (int) floor(log10(abs($data))));
            $node->data = (string) preg_replace('/(\.\d+?)0+$/', '$1', number_format($data, $decimals, '.', ''));
        }

        return $node;
    }

    /**
     * An attribute cannot be null, and null in a list without an element of its own would mark the parent as null.
     */
    public function visitProperty(PropertyMetadata $metadata, mixed $data): void
    {
        if (null === $data && ($metadata->xmlAttribute || $metadata->xmlValue || $metadata->xmlCollectionInline)) {
            return;
        }

        $this->visitor->visitProperty($metadata, $data);
    }

    /**
     * @param array{name: string, params: array<mixed>} $type
     */
    public function visitNull(mixed $data, array $type): mixed
    {
        return $this->visitor->visitNull($data, $type);
    }

    /**
     * @param array{name: string, params: array<mixed>} $type
     */
    public function visitBoolean(bool $data, array $type): mixed
    {
        return $this->visitor->visitBoolean($data, $type);
    }

    /**
     * @param array{name: string, params: array<mixed>} $type
     */
    public function visitInteger(int $data, array $type): mixed
    {
        return $this->visitor->visitInteger($data, $type);
    }

    /**
     * @param array<array-key, mixed> $data
     * @param array{name: string, params: array<mixed>} $type
     */
    public function visitArray(array $data, array $type): void
    {
        $this->visitor->visitArray($data, $type);
    }

    /**
     * @param array{name: string, params: array<mixed>} $type
     */
    public function startVisitingObject(ClassMetadata $metadata, object $data, array $type): void
    {
        $this->visitor->startVisitingObject($metadata, $data, $type);
    }

    /**
     * @param array{name: string, params: array<mixed>} $type
     */
    public function endVisitingObject(ClassMetadata $metadata, object $data, array $type): void
    {
        $this->visitor->endVisitingObject($metadata, $data, $type);
    }

    public function prepare(mixed $data): mixed
    {
        // @phpstan-ignore method.internalInterface (part of the interface that every visitor has to implement)
        return $this->visitor->prepare($data);
    }

    public function setNavigator(GraphNavigatorInterface $navigator): void
    {
        // @phpstan-ignore method.internalInterface (part of the interface that every visitor has to implement)
        $this->visitor->setNavigator($navigator);
    }

    public function getResult(mixed $data): mixed
    {
        // @phpstan-ignore method.internalInterface (part of the interface that every visitor has to implement)
        return $this->visitor->getResult($data);
    }
}
