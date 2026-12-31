<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Tests\Unit;

use Closure;
use DOMDocument;
use DOMElement;
use LogicException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Random\Engine\Xoshiro256StarStar;
use Random\Randomizer;
use TemplateProvider\BMEcat\DocumentBuilder;
use TemplateProvider\BMEcat\Exception\InvalidDocumentException;
use TemplateProvider\BMEcat\Exception\InvalidNumberException;
use TemplateProvider\BMEcat\Exception\MissingDocumentException;
use TemplateProvider\BMEcat\Node\ArticleDetails;
use TemplateProvider\BMEcat\Node\ArticleFeature;
use TemplateProvider\BMEcat\Node\ArticlePrice;
use TemplateProvider\BMEcat\Node\ArticleStatus;
use TemplateProvider\BMEcat\Node\CatalogStructure;
use TemplateProvider\BMEcat\Node\Document;
use TemplateProvider\BMEcat\Node\FeatureValue;
use TemplateProvider\BMEcat\Node\Keyword;
use TemplateProvider\BMEcat\Node\Mime;
use TemplateProvider\BMEcat\Node\NodeInterface;
use TemplateProvider\BMEcat\Node\Variants;
use TemplateProvider\BMEcat\OutputFormat;
use TemplateProvider\BMEcat\Tests\Characterisation\Catalogs;
use TemplateProvider\BMEcat\Tests\Documents;

final class DocumentBuilderTest extends TestCase
{
    /**
     * The first three files are valid against the DTD and the XML schema of BMEcat 1.2, see AGENTS.md.
     *
     * @param Closure(): Document $document
     */
    #[DataProvider('documents')]
    public function test_the_standard_format(string $file, Closure $document): void
    {
        self::assertStringEqualsFile(__DIR__ . '/../Fixtures/Standard/' . $file, DocumentBuilder::create()->setDocument($document())->toString());
    }

    /**
     * @return iterable<string, array{string, Closure(): Document}>
     */
    public static function documents(): iterable
    {
        yield 'new catalog' => ['new-catalog.xml', Documents::newCatalog(...)];

        yield 'update of products' => ['update-products.xml', Documents::updateProducts(...)];

        yield 'update of prices' => ['update-prices.xml', Documents::updatePrices(...)];

        yield 'shop with incomplete data' => ['shop.xml', Catalogs::shop(...)];
    }

    #[DataProvider('texts')]
    public function test_every_text_gives_readable_xml(string $text, string $expected): void
    {
        $status = new ArticleStatus();
        $status->setType($text);
        $status->setValue($text);
        $document = self::read($status);

        self::assertSame($expected, $document->documentElement?->textContent);
        self::assertSame($expected, $document->documentElement->getAttribute('type'));
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function texts(): iterable
    {
        yield 'markup' => ['<b>&amp;</b> "\'', '<b>&amp;</b> "\''];

        yield 'end of a CDATA section' => ['a]]>b', 'a]]>b'];

        yield 'two ends of a CDATA section' => [']]>]]>', ']]>]]>'];

        yield 'surrogate' => ["a\xED\xA0\x80b", 'a???b'];

        yield 'cut in the middle of a character' => [substr('Käse', 0, 2), 'K?'];

        yield 'control characters' => ["a\x0B\x1F\x08b\tc\nd", "ab\tc\nd"];

        yield 'null byte' => ["before\0after", 'beforeafter'];

        yield 'no character of XML' => ["a\u{FFFE}\u{FFFF}b", 'ab'];

        yield 'around the gaps of XML' => ["\u{D7FF}\u{E000}\u{FFFD}\u{10000}\u{10FFFF}", "\u{D7FF}\u{E000}\u{FFFD}\u{10000}\u{10FFFF}"];

        yield 'not UTF-8' => ["K\xE4se", 'K?se'];

        yield 'emoji' => ['😀', '😀'];
    }

    /**
     * The same texts in every run.
     */
    public function test_odd_texts_give_readable_xml(): void
    {
        $random = new Randomizer(new Xoshiro256StarStar(20030509));
        $parts = [']]>', ']]', '>', '<![CDATA[', '&', '<', '"', "'", "\0", "\x0B", "\t", "\n", 'ü', "\xC3", "\u{FFFF}", '😀', ' ', '--', '?>', 'a'];

        for ($i = 0; $i < 500; ++$i) {
            $text = '';

            for ($length = $random->getInt(1, 12); 0 < $length; --$length) {
                $text .= $parts[$random->getInt(0, \count($parts) - 1)];
            }

            // what is left when the characters without a place in XML are gone
            $expected = str_replace(["\0", "\x0B", "\u{FFFF}"], '', mb_scrub($text, 'UTF-8'));
            $status = Documents::node(ArticleStatus::class, ['type' => $text, 'value' => $text]);
            $element = self::read($status)->documentElement;

            self::assertSame($expected, $element?->textContent, bin2hex($text));
            self::assertSame($expected, $element->getAttribute('type'), bin2hex($text));
        }
    }

    #[DataProvider('numbers')]
    public function test_numbers_are_decimal_numbers(float $number, string $expected): void
    {
        $price = new ArticlePrice();
        $price->setPrice($number);

        self::assertSame($expected, self::read($price)->getElementsByTagName('PRICE_AMOUNT')->item(0)?->textContent);
    }

    /**
     * @return iterable<string, array{float, string}>
     */
    public static function numbers(): iterable
    {
        yield 'whole' => [12.0, '12'];

        yield 'zero' => [0.0, '0'];

        yield 'ends with zero' => [100.0, '100'];

        yield 'decimals' => [1234.5, '1234.5'];

        yield 'inexact sum' => [0.1 + 0.2, '0.3'];

        yield 'very small' => [0.00001234, '0.00001234'];

        yield 'smaller' => [-1.5E-7, '-0.00000015'];

        yield 'many digits' => [0.000012345678901234, '0.000012345678901234'];

        yield 'very large' => [1.0E+15, '1000000000000000'];
    }

    public function test_version_1_keeps_a_decimal_place(): void
    {
        $price = new ArticlePrice();
        $price->setPrice(1.0E+15);

        self::assertStringContainsString('>1000000000000000.0<', DocumentBuilder::create()->setFormat(OutputFormat::Version1)->setDocument($price)->toString());
    }

    #[DataProvider('impossible_numbers')]
    public function test_what_is_not_a_number_is_refused(float $number): void
    {
        $price = new ArticlePrice();
        $price->setPrice($number);
        $builder = DocumentBuilder::create()->setDocument($price);

        $this->expectException(InvalidNumberException::class);
        $this->expectExceptionMessage('The number ' . var_export($number, true) . ' cannot be written into a catalog.');
        $builder->toString();
    }

    /**
     * @return iterable<string, array{float}>
     */
    public static function impossible_numbers(): iterable
    {
        yield 'NAN' => [NAN];

        yield 'INF' => [INF];
    }

    public function test_a_builder_can_be_used_twice(): void
    {
        $builder = DocumentBuilder::create()->setDocument(Documents::updatePrices());

        self::assertSame($builder->toString(), $builder->toString());
    }

    public function test_variants_take_the_place_of_the_value(): void
    {
        $value = new FeatureValue();
        $value->setValue('M8');

        $feature = new ArticleFeature();
        $feature->setValue([$value]);
        self::assertSame(['FNAME', 'FVALUE'], self::children($feature));

        $feature->setVariants('');
        self::assertSame(['FNAME', 'FVALUE'], self::children($feature));

        $feature->setVariants('M6');
        self::assertSame(['FNAME', 'VARIANTS'], self::children($feature));

        $variants = new Variants();
        $variants->setArticleOrder(7);
        $feature->setVariantList($variants);
        self::assertSame(['FNAME', 'VARIANTS'], self::children($feature));
        self::assertStringContainsString('<VORDER>7</VORDER>', self::version1($feature));
    }

    /**
     * Such a text was allowed in 1.x, although BMEcat wants elements in VARIANTS.
     */
    public function test_a_text_as_variants_stays(): void
    {
        $feature = Documents::node(ArticleFeature::class, ['name' => 'Size', 'variants' => 'M6']);
        $builder = DocumentBuilder::create()->setDocument($feature);

        self::assertStringContainsString('<VARIANTS><![CDATA[M6]]></VARIANTS>', $builder->toString());
        self::assertCount(2, $builder->validate());

        $feature->setVariants('0');
        self::assertStringContainsString('<VARIANTS><![CDATA[0]]></VARIANTS>', self::version1($feature));
    }

    public function test_a_node_that_bmecat_does_not_know(): void
    {
        $node = new class implements NodeInterface {};

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('BMEcat has no element for ' . $node::class . '.');
        DocumentBuilder::create()->setDocument($node)->toString();
    }

    public function test_spaces_do_not_fill_an_element(): void
    {
        $group = Documents::node(CatalogStructure::class, ['group_name' => ' ', 'group_description' => ' ', 'mimes' => [Documents::node(Mime::class, ['source' => ' '])]]);
        $xml = DocumentBuilder::create()->setDocument($group)->toString();

        self::assertStringContainsString('GROUP_NAME', $xml);
        self::assertStringNotContainsString('GROUP_DESCRIPTION', $xml);
        self::assertStringNotContainsString('MIME', $xml);
    }

    public function test_a_document_is_required(): void
    {
        $this->expectException(MissingDocumentException::class);
        DocumentBuilder::create()->toString();
    }

    public function test_it_gives_back_what_it_got(): void
    {
        $document = new Keyword();
        $builder = DocumentBuilder::create()->setFormat(OutputFormat::Version1)->setDocument($document);

        self::assertSame($document, $builder->getDocument());
        self::assertSame(OutputFormat::Version1, $builder->getFormat());
        self::assertSame(OutputFormat::Standard, DocumentBuilder::create()->getFormat());
        self::assertNull(DocumentBuilder::create()->getDocument());
    }

    public function test_a_valid_document_passes(): void
    {
        $this->expectNotToPerformAssertions();
        DocumentBuilder::create()->setDocument(Documents::newCatalog())->assertValid();
    }

    public function test_an_invalid_document_is_refused(): void
    {
        $details = new ArticleDetails();
        $details->setDescriptionShort('');
        $builder = DocumentBuilder::create()->setDocument($details);

        try {
            $builder->assertValid();
            self::fail('No exception.');
        } catch (InvalidDocumentException $e) {
            self::assertSame('ARTICLE_DETAILS/DESCRIPTION_SHORT is empty.', $e->getMessage());
            self::assertCount(1, $e->violations);
        }

        $details->setEan(str_repeat('1', 15));
        $details->setSegment(str_repeat('s', 101));

        $this->expectExceptionMessage('ARTICLE_DETAILS/DESCRIPTION_SHORT is empty. (and 2 more)');
        $builder->assertValid();
    }

    private static function read(NodeInterface $node): DOMDocument
    {
        return self::parse(DocumentBuilder::create()->setDocument($node)->toString());
    }

    /**
     * @return list<string>
     */
    private static function children(NodeInterface $node): array
    {
        $document = self::parse(self::version1($node));
        $names = [];

        for ($child = $document->documentElement?->firstElementChild; $child instanceof DOMElement; $child = $child->nextElementSibling) {
            $names[] = $child->tagName;
        }

        return $names;
    }

    private static function parse(string $xml): DOMDocument
    {
        self::assertNotSame('', $xml);
        $document = new DOMDocument();
        self::assertTrue($document->loadXML($xml));

        return $document;
    }

    private static function version1(NodeInterface $node): string
    {
        return DocumentBuilder::create()->setFormat(OutputFormat::Version1)->setDocument($node)->toString();
    }
}
