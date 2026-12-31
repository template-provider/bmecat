<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Tests\Characterisation;

use JMS\Serializer\SerializationContext;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use TemplateProvider\BMEcat\DocumentBuilder;
use TemplateProvider\BMEcat\Node\NodeInterface;
use TemplateProvider\BMEcat\OutputFormat;
use Throwable;

/**
 * Compares the XML of every node with that of version 1.2.0.
 *
 * Fixtures/1.2.0 was written by the code of that version and never changes. Where a bug was fixed, Fixtures/3.0.0 holds
 * the new output of the same node.
 */
final class OutputTest extends TestCase
{
    #[DataProvider('nodes')]
    public function test_nodes_have_the_same_output(string $name): void
    {
        self::assertMatches($name . '.txt', implode("\n", [
            '# empty', self::serialize(static fn (): NodeInterface => Nodes::empty($name)),
            '# empty, with null values', self::serialize(static fn (): NodeInterface => Nodes::empty($name), true),
            '# every setter used', self::serialize(static fn (): NodeInterface => Nodes::full($name)),
        ]));
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function nodes(): iterable
    {
        foreach (array_keys(Nodes::api()) as $name) {
            yield $name => [$name];
        }
    }

    public function test_a_catalog_has_the_same_output(): void
    {
        self::assertMatches('catalog.xml', self::serialize(Catalogs::shop(...)));
    }

    public function test_a_catalog_with_null_values_has_the_same_output(): void
    {
        self::assertMatches('catalog-with-null-values.xml', self::serialize(Catalogs::shop(...), true));
    }

    private static function assertMatches(string $file, string $actual): void
    {
        $old = __DIR__ . '/../Fixtures/1.2.0/' . $file;
        $new = __DIR__ . '/../Fixtures/3.0.0/' . $file;

        if (!is_file($new)) {
            self::assertStringEqualsFile($old, $actual);

            return;
        }

        self::assertStringEqualsFile($new, $actual);
        self::assertStringNotEqualsFile($old, $actual, 'Fixtures/3.0.0/' . $file . ' is not needed.');
    }

    /**
     * @param callable(): NodeInterface $node
     */
    private static function serialize(callable $node, bool $nullValues = false): string
    {
        $builder = (new DocumentBuilder(null, SerializationContext::create()->setSerializeNull($nullValues)))->setFormat(OutputFormat::Version1);

        try {
            return $builder->setDocument($node())->toString();
        } catch (Throwable $e) {
            return $e::class . "\n";
        }
    }
}
