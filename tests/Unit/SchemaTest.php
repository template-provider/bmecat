<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Tests\Unit;

use DOMDocument;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;

/**
 * Against the official schema, which is not part of this repository, see AGENTS.md.
 */
final class SchemaTest extends TestCase
{
    #[TestWith(['new-catalog.xml', 'bmecat_new_catalog'])]
    #[TestWith(['update-products.xml', 'bmecat_update_products'])]
    #[TestWith(['update-prices.xml', 'bmecat_update_prices'])]
    public function test_documents_are_valid(string $file, string $schema): void
    {
        $directory = getenv('BMECAT_SCHEMA_DIR');

        if (false === $directory) {
            self::markTestSkipped('BMECAT_SCHEMA_DIR is not set.');
        }

        // the schema has a namespace of its own, documents use that of the DTD
        $xml = (string) file_get_contents(__DIR__ . '/../Fixtures/Standard/' . $file);
        $xml = str_replace('http://www.bmecat.org/bmecat/1.2/', 'http://www.bmecat.org/XMLSchema/1.2/', $xml);
        self::assertNotSame('', $xml);

        $document = new DOMDocument();
        $document->loadXML($xml);

        self::assertTrue($document->schemaValidate($directory . '/' . $schema . '_1_2.xsd'));
    }
}
