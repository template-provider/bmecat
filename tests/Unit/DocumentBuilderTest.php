<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Tests\Unit;

use Closure;
use DOMDocument;
use DOMElement;
use JMS\Serializer\SerializationContext;
use JMS\Serializer\SerializerBuilder;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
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
     * @param Closure(): Document $document
     */
    #[DataProvider('documents')]
    public function test_a_serializer_from_outside_gives_the_same_result(string $file, Closure $document): void
    {
        $builder = DocumentBuilder::create(SerializerBuilder::create()->build());
        $expected = str_replace("\r", '', (string) file_get_contents(__DIR__ . '/../Fixtures/Standard/' . $file));
        $expected = str_replace('0.00001', '1.0E-5', $expected);

        self::assertXmlStringEqualsXmlString($expected, $builder->setDocument($document())->toString());
        self::assertStringContainsString("\n  <HEADER>\n    <GENERATOR_INFO>", $builder->toString());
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

    public function test_null_values_are_not_part_of_the_standard_format(): void
    {
        $builder = new DocumentBuilder(null, SerializationContext::create()->setSerializeNull(true));

        self::assertStringEqualsFile(__DIR__ . '/../Fixtures/Standard/new-catalog.xml', $builder->setDocument(Documents::newCatalog())->toString());
        self::assertTrue($builder->getContext()->shouldSerializeNull());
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

        yield 'control characters' => ["a\x0B\x1F\x08b\tc\nd", "ab\tc\nd"];

        yield 'null byte' => ["before\0after", 'beforeafter'];

        yield 'no character of XML' => ["a\u{FFFE}\u{FFFF}b", 'ab'];

        yield 'around the gaps of XML' => ["\u{D7FF}\u{E000}\u{FFFD}\u{10000}\u{10FFFF}", "\u{D7FF}\u{E000}\u{FFFD}\u{10000}\u{10FFFF}"];

        yield 'not UTF-8' => ["K\xE4se", 'K?se'];

        yield 'emoji' => ['😀', '😀'];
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

        self::assertStringContainsString('>1000000000000000.0<', DocumentBuilder::create(null, OutputFormat::Version1)->setDocument($price)->toString());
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

    public function test_the_settings_of_the_context_can_change_later(): void
    {
        $details = new ArticleDetails();
        $details->setDescriptionShort('Screw');

        $builder = DocumentBuilder::create(null, OutputFormat::Version1)->setDocument($details);
        self::assertStringNotContainsString('EAN', $builder->toString());

        $builder->getContext()->setSerializeNull(true);
        self::assertStringContainsString('<EAN xsi:nil="true"/>', $builder->toString());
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

    public function test_spaces_do_not_fill_an_element(): void
    {
        $group = Documents::node(CatalogStructure::class, ['group_name' => ' ', 'group_description' => ' ', 'mimes' => [Documents::node(Mime::class, ['source' => ' '])]]);
        $xml = DocumentBuilder::create()->setDocument($group)->toString();

        self::assertStringContainsString('GROUP_NAME', $xml);
        self::assertStringNotContainsString('GROUP_DESCRIPTION', $xml);
        self::assertStringNotContainsString('MIME', $xml);
    }

    public function test_an_element_of_your_own_comes_last(): void
    {
        $node = new ExtendedDetails();
        $node->setDescriptionShort('Screw');
        $node->setRemarks('None');

        self::assertStringContainsString("<REMARKS><![CDATA[None]]></REMARKS>\n  <EXTRA><![CDATA[own]]></EXTRA>\n", DocumentBuilder::create()->setDocument($node)->toString());
    }

    public function test_a_document_is_required(): void
    {
        $this->expectException(MissingDocumentException::class);
        DocumentBuilder::create()->toString();
    }

    public function test_it_gives_back_what_it_got(): void
    {
        $serializer = SerializerBuilder::create()->build();
        $context = SerializationContext::create();
        $document = new Keyword();
        $builder = (new DocumentBuilder($serializer, $context))->setFormat(OutputFormat::Version1)->setDocument($document);

        self::assertSame($serializer, $builder->getSerializer());
        self::assertSame($context, $builder->getContext());
        self::assertSame($document, $builder->getDocument());
        self::assertSame(OutputFormat::Version1, $builder->getFormat());
        self::assertSame(OutputFormat::Standard, DocumentBuilder::create()->getFormat());
        self::assertNull(DocumentBuilder::create()->getDocument());
        self::assertSame($serializer, DocumentBuilder::create($serializer)->getSerializer());
    }

    public function test_its_serializer_still_knows_json(): void
    {
        self::assertSame('{"value":"screw"}', DocumentBuilder::create()->getSerializer()->serialize(Documents::node(Keyword::class, ['value' => 'screw']), 'json'));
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
        return DocumentBuilder::create(null, OutputFormat::Version1)->setDocument($node)->toString();
    }
}
