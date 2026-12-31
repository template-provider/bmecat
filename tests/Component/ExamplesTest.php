<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Tests\Component;

use DOMDocument;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;

/**
 * Runs the examples, which use only the public methods, and compares what they write with examples/expected.
 */
final class ExamplesTest extends TestCase
{
    private const string EXAMPLES = __DIR__ . '/../../examples/';

    #[TestWith(['small-catalog', 'xml'])]
    #[TestWith(['price-update', 'xml'])]
    #[TestWith(['product-update', 'xml'])]
    #[TestWith(['version-1', 'xml'])]
    #[TestWith(['validation', 'txt'])]
    public function test_an_example_prints_what_is_expected(string $name, string $extension): void
    {
        self::assertStringEqualsFile(self::EXAMPLES . 'expected/' . $name . '.' . $extension, $this->runExample($name));
    }

    public function test_the_large_catalog(): void
    {
        $file = (string) tempnam(sys_get_temp_dir(), 'bmecat');

        try {
            $output = $this->runExample('large-catalog', $file, '10');

            self::assertFileEquals(self::EXAMPLES . 'expected/large-catalog.xml', $file);
            self::assertSame('Left out: Article "SCREW-10": ARTICLE/ARTICLE_DETAILS/DESCRIPTION_SHORT is empty.' . PHP_EOL, $output);
        } finally {
            unlink($file);
        }
    }

    public function test_every_example_is_tested(): void
    {
        self::assertSame(
            ['.', '..', 'expected', 'large-catalog.php', 'price-update.php', 'product-update.php', 'small-catalog.php', 'validation.php', 'version-1.php'],
            scandir(self::EXAMPLES),
        );
    }

    /**
     * Against the official schema, which is not part of this repository, see AGENTS.md.
     */
    #[DataProvider('documents')]
    public function test_documents_are_valid(string $file): void
    {
        $directory = getenv('BMECAT_SCHEMA_DIR');

        if (false === $directory) {
            self::markTestSkipped('BMECAT_SCHEMA_DIR is not set.');
        }

        $xml = (string) file_get_contents($file);
        self::assertSame(1, preg_match('#http://www.bmecat.org/bmecat/1.2/(\w+)#', $xml, $match));
        // the schema has a namespace of its own, documents use that of the DTD
        $xml = str_replace('http://www.bmecat.org/bmecat/1.2/', 'http://www.bmecat.org/XMLSchema/1.2/', $xml);

        $document = new DOMDocument();
        $document->loadXML($xml);

        self::assertTrue($document->schemaValidate($directory . '/' . $match[1] . '_1_2.xsd'));
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function documents(): iterable
    {
        foreach (['small-catalog', 'large-catalog', 'price-update', 'product-update'] as $name) {
            yield $name => [self::EXAMPLES . 'expected/' . $name . '.xml'];
        }

        foreach (['new-catalog', 'update-products', 'update-prices'] as $name) {
            yield 'every element, ' . $name => [__DIR__ . '/../Fixtures/Standard/' . $name . '.xml'];
        }
    }

    private function runExample(string $name, string ...$arguments): string
    {
        ob_start();

        try {
            // $argv is what the example sees when it is called on the command line
            (static function (string ...$argv): void {
                require $argv[0];
            })(self::EXAMPLES . $name . '.php', ...$arguments);
        } finally {
            $output = (string) ob_get_clean();
        }

        return $output;
    }
}
