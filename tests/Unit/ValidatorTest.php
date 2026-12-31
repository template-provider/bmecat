<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Tests\Unit;

use DOMDocument;
use DOMElement;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use TemplateProvider\BMEcat\DocumentBuilder;
use TemplateProvider\BMEcat\Node\ArticleDetails;
use TemplateProvider\BMEcat\Node\ArticleStatus;
use TemplateProvider\BMEcat\Node\BuyerAid;
use TemplateProvider\BMEcat\Node\CatalogStructure;
use TemplateProvider\BMEcat\Node\Document;
use TemplateProvider\BMEcat\Node\Keyword;
use TemplateProvider\BMEcat\Node\Mime;
use TemplateProvider\BMEcat\Node\NodeInterface;
use TemplateProvider\BMEcat\Tests\Characterisation\Catalogs;
use TemplateProvider\BMEcat\Tests\Documents;
use TemplateProvider\BMEcat\Type\ArticleStatusType;
use TemplateProvider\BMEcat\Validation\Validator;
use TemplateProvider\BMEcat\Xml\Element;

final class ValidatorTest extends TestCase
{
    public function test_complete_documents_are_valid(): void
    {
        foreach ([Documents::newCatalog(), Documents::updateProducts(), Documents::updatePrices()] as $document) {
            self::assertSame([], DocumentBuilder::create()->setDocument($document)->validate());
        }
    }

    public function test_it_names_the_article(): void
    {
        $violations = DocumentBuilder::create()->setDocument(Catalogs::shop())->validate();

        self::assertSame([
            'BMECAT/T_NEW_CATALOG/CATALOG_GROUP_SYSTEM/CATALOG_STRUCTURE/MIME_INFO/MIME/MIME_SOURCE is empty.',
            'Article "SCREW-8": BMECAT/T_NEW_CATALOG/ARTICLE/ARTICLE_FEATURES has REFERENCE_FEATURE_GROUP_ID and REFERENCE_FEATURE_GROUP_NAME, only one of them is allowed.',
            'Article "0815": BMECAT/T_NEW_CATALOG/ARTICLE/ARTICLE_DETAILS/DESCRIPTION_SHORT is empty.',
            'Article "0815": BMECAT/T_NEW_CATALOG/ARTICLE/ARTICLE_ORDER_DETAILS/ORDER_UNIT is empty.',
            'Article "0815": BMECAT/T_NEW_CATALOG/ARTICLE/ARTICLE_PRICE_DETAILS is missing.',
        ], array_map(strval(...), $violations));
        self::assertSame('SCREW-8', $violations[1]->supplierAid);
    }

    public function test_a_document_needs_a_header_and_a_transaction(): void
    {
        self::assertSame(
            ['BMECAT/HEADER is missing.', 'BMECAT needs one of T_NEW_CATALOG, T_UPDATE_PRODUCTS, T_UPDATE_PRICES.'],
            array_map(strval(...), DocumentBuilder::create()->setDocument(new Document())->validate()),
        );
    }

    /**
     * @param list<string> $expected
     */
    #[DataProvider('incomplete')]
    public function test_it_reports_what_is_left_out_although_it_says_something(NodeInterface $node, array $expected): void
    {
        self::assertSame($expected, array_map(strval(...), DocumentBuilder::create()->setDocument($node)->validate()));
    }

    /**
     * @return iterable<string, array{NodeInterface, list<string>}>
     */
    public static function incomplete(): iterable
    {
        $details = static fn (array $data): ArticleDetails => Documents::node(ArticleDetails::class, ['description_short' => 'Screw', ...$data]);
        $group = static fn (Mime ...$mimes): CatalogStructure => Documents::node(CatalogStructure::class, ['group_id' => '1', 'group_name' => 'Screws', 'parent_id' => '0', 'mimes' => $mimes]);

        yield 'status without a text' => [
            $details(['article_status' => [Documents::node(ArticleStatus::class, ['type' => ArticleStatusType::Bargain])]]),
            ['ARTICLE_DETAILS/ARTICLE_STATUS is empty.'],
        ];

        yield 'number of the buyer with a type only' => [
            $details(['buyer_aids' => [Documents::node(BuyerAid::class, ['type' => 'main'])]]),
            ['ARTICLE_DETAILS/BUYER_AID is empty.'],
        ];

        yield 'keyword without anything' => [$details(['keywords' => [new Keyword()]]), []];

        yield 'image without a source' => [
            $group(Documents::node(Mime::class, ['source' => ' ', 'description' => 'A screw'])),
            ['CATALOG_STRUCTURE/MIME_INFO/MIME/MIME_SOURCE is empty.'],
        ];

        yield 'image without anything' => [$group(new Mime()), []];
    }

    public function test_only_version_1_2_is_valid(): void
    {
        $document = Documents::newCatalog();
        $document->setVersion('2005');

        self::assertSame(['BMECAT/@version is "2005", allowed are 1.2.'], array_map(strval(...), DocumentBuilder::create()->setDocument($document)->validate()));
    }

    /**
     * @param list<string> $expected
     */
    #[DataProvider('elements')]
    public function test_it_finds_what_the_standard_does_not_allow(string $xml, array $expected): void
    {
        self::assertSame($expected, array_map(strval(...), (new Validator())->validateElement(self::element($xml))));
    }

    /**
     * @return iterable<string, array{string, list<string>}>
     */
    public static function elements(): iterable
    {
        yield 'longest text' => ['<DESCRIPTION_SHORT>' . str_repeat('ü', 80) . '</DESCRIPTION_SHORT>', []];

        yield 'one more' => ['<DESCRIPTION_SHORT>' . str_repeat('ü', 81) . '</DESCRIPTION_SHORT>', ['DESCRIPTION_SHORT has 81 characters, 80 are allowed: "' . str_repeat('ü', 40) . '...".']];

        yield 'longest name of a feature group' => ['<FEATURE_GROUP_NAME>' . str_repeat('ü', 60) . '</FEATURE_GROUP_NAME>', []];

        yield 'one more in a feature group' => ['<FEATURE_GROUP_NAME>' . str_repeat('ü', 61) . '</FEATURE_GROUP_NAME>', ['FEATURE_GROUP_NAME has 61 characters, 60 are allowed: "' . str_repeat('ü', 40) . '...".']];

        yield 'text too long' => ['<EAN>123456789012345</EAN>', ['EAN has 15 characters, 14 are allowed: "123456789012345".']];

        yield '40 characters are shown' => ['<BOXNO>' . str_repeat('ä', 40) . '</BOXNO>', ['BOXNO has 40 characters, 20 are allowed: "' . str_repeat('ä', 40) . '".']];

        yield 'more are cut off' => ['<BOXNO>' . str_repeat('ä', 41) . '</BOXNO>', ['BOXNO has 41 characters, 20 are allowed: "' . str_repeat('ä', 40) . '...".']];

        yield 'only spaces' => ['<EAN>  </EAN>', ['EAN is empty.']];

        yield 'one of a list' => ['<MIME_PURPOSE>logo</MIME_PURPOSE>', []];

        yield 'none of a list' => ['<MIME_PURPOSE>poster</MIME_PURPOSE>', ['MIME_PURPOSE is "poster", allowed are thumbnail, normal, detail, data_sheet, logo, others.']];

        yield 'pattern' => ['<CATALOG_VERSION>1</CATALOG_VERSION>', ['CATALOG_VERSION is "1", which is not a valid value.']];

        yield 'integer' => ['<QUANTITY_MIN>1.5</QUANTITY_MIN>', ['QUANTITY_MIN is "1.5", which is not a valid integer.']];

        yield 'number' => ['<PRICE_AMOUNT>-1.5</PRICE_AMOUNT>', []];

        yield 'number with an exponent' => ['<PRICE_AMOUNT>1E5</PRICE_AMOUNT>', ['PRICE_AMOUNT is "1E5", which is not a valid number.']];

        yield 'boolean' => ['<DAILY_PRICE>TRUE</DAILY_PRICE>', []];

        yield 'date' => ['<DATE>2024-02-29</DATE>', []];

        yield 'date that does not exist' => ['<DATE>2023-02-29</DATE>', ['DATE is "2023-02-29", which is not a valid date.']];

        yield 'date of another form' => ['<DATE>01.02.2024</DATE>', ['DATE is "01.02.2024", which is not a valid date.']];

        yield 'time' => ['<TIME>24:00</TIME>', ['TIME is "24:00", which is not a valid time.']];

        yield 'missing child' => ['<UNITS/>', ['UNITS/UNIT is missing.']];

        yield 'child used twice' => ['<UNIT><UNIT_ID>1</UNIT_ID><UNIT_ID>2</UNIT_ID></UNIT>', ['UNIT/UNIT_ID occurs 2 times, only one is allowed.']];

        yield 'optional child used twice' => ['<UNIT><UNIT_ID>1</UNIT_ID><UNIT_NAME>2</UNIT_NAME><UNIT_NAME>2</UNIT_NAME></UNIT>', ['UNIT/UNIT_NAME occurs 2 times, only one is allowed.']];

        yield 'neither value nor variants' => ['<FEATURE><FNAME>a</FNAME></FEATURE>', ['FEATURE needs one of VARIANTS, FVALUE.']];

        yield 'missing attribute' => ['<SUPPLIER_ID>1</SUPPLIER_ID>', ['SUPPLIER_ID/@type is missing.']];

        yield 'optional attribute' => ['<BUYER_ID>1</BUYER_ID>', []];

        yield 'wrong attribute' => ['<CATALOG_STRUCTURE type="twig"><GROUP_ID>1</GROUP_ID><GROUP_NAME>1</GROUP_NAME><PARENT_ID>0</PARENT_ID></CATALOG_STRUCTURE>', ['CATALOG_STRUCTURE/@type is "twig", allowed are root, node, leaf.']];

        yield 'attribute that depends on the place' => ['<BUYER><BUYER_NAME>a</BUYER_NAME><ADDRESS type="supplier"/></BUYER>', ['BUYER/ADDRESS/@type is "supplier", allowed are buyer.']];

        yield 'own type of price' => ['<ARTICLE_PRICE price_type="udp_summer"><PRICE_AMOUNT>1</PRICE_AMOUNT></ARTICLE_PRICE>', []];

        yield 'references' => [
            '<T_NEW_CATALOG>'
            . '<CATALOG_GROUP_SYSTEM><GROUP_SYSTEM_ID>g1</GROUP_SYSTEM_ID>' . self::group('g1') . self::group('g1') . '</CATALOG_GROUP_SYSTEM>'
            . self::article('a1') . self::article('a1') . self::article('a2')
            . self::map('a1', 'g1') . self::map('a1', 'g1') . self::map('a3', 'g1') . self::map('a2', 'g2')
            . '</T_NEW_CATALOG>',
            [
                'T_NEW_CATALOG/CATALOG_GROUP_SYSTEM/CATALOG_STRUCTURE/GROUP_ID is used twice: "g1".',
                'T_NEW_CATALOG/ARTICLE/SUPPLIER_AID is used twice: "a1".',
                'T_NEW_CATALOG/ARTICLE_TO_CATALOGGROUP_MAP is used twice: "a1" in group "g1".',
                'T_NEW_CATALOG/ARTICLE_TO_CATALOGGROUP_MAP/ART_ID is "a3", which is not an article of this catalog.',
                'T_NEW_CATALOG/ARTICLE_TO_CATALOGGROUP_MAP/CATALOG_GROUP_ID is "g2", which is not a group of this catalog.',
            ],
        ];
    }

    public function test_an_article_has_other_rules_in_an_update(): void
    {
        $article = self::element('<ARTICLE><SUPPLIER_AID>1</SUPPLIER_AID>' . self::prices() . '</ARTICLE>');
        $validator = new Validator();

        self::assertSame([], $validator->validateElement($article, 'T_UPDATE_PRICES'));
        self::assertSame([
            'Article "1": ARTICLE/@mode is missing.',
            'Article "1": ARTICLE/ARTICLE_DETAILS is missing.',
            'Article "1": ARTICLE/ARTICLE_ORDER_DETAILS is missing.',
        ], array_map(strval(...), $validator->validateElement($article, 'T_UPDATE_PRODUCTS')));
        self::assertCount(2, $validator->validateElement($article, 'T_NEW_CATALOG'));
    }

    public function test_a_number_is_only_named_for_its_own_article(): void
    {
        $catalog = self::element('<T_NEW_CATALOG><ARTICLE><SUPPLIER_AID>1</SUPPLIER_AID></ARTICLE><CATALOG_GROUP_SYSTEM/></T_NEW_CATALOG>');
        $violations = (new Validator())->validateElement($catalog);

        self::assertSame(['1', '1', '1', null], array_column($violations, 'supplierAid'));
    }

    private static function element(string $xml): Element
    {
        self::assertNotSame('', $xml);
        $document = new DOMDocument();
        $document->loadXML($xml);
        self::assertInstanceOf(DOMElement::class, $document->documentElement);

        return self::convert($document->documentElement);
    }

    private static function convert(DOMElement $element): Element
    {
        $children = [];

        for ($child = $element->firstElementChild; $child instanceof DOMElement; $child = $child->nextElementSibling) {
            $children[] = self::convert($child);
        }

        $attributes = [];

        foreach (['type', 'price_type'] as $name) {
            if ($element->hasAttribute($name)) {
                $attributes[$name] = $element->getAttribute($name);
            }
        }

        return new Element($element->tagName, $attributes, [] === $children ? $element->textContent : $children);
    }

    private static function prices(): string
    {
        return '<ARTICLE_PRICE_DETAILS><ARTICLE_PRICE price_type="nrp"><PRICE_AMOUNT>1</PRICE_AMOUNT></ARTICLE_PRICE></ARTICLE_PRICE_DETAILS>';
    }

    private static function article(string $id): string
    {
        return '<ARTICLE><SUPPLIER_AID>' . $id . '</SUPPLIER_AID><ARTICLE_DETAILS><DESCRIPTION_SHORT>a</DESCRIPTION_SHORT></ARTICLE_DETAILS>'
            . '<ARTICLE_ORDER_DETAILS><ORDER_UNIT>C62</ORDER_UNIT></ARTICLE_ORDER_DETAILS>' . self::prices() . '</ARTICLE>';
    }

    private static function group(string $id): string
    {
        return '<CATALOG_STRUCTURE type="leaf"><GROUP_ID>' . $id . '</GROUP_ID><GROUP_NAME>a</GROUP_NAME><PARENT_ID>1</PARENT_ID></CATALOG_STRUCTURE>';
    }

    private static function map(string $article, string $group): string
    {
        return '<ARTICLE_TO_CATALOGGROUP_MAP><ART_ID>' . $article . '</ART_ID><CATALOG_GROUP_ID>' . $group . '</CATALOG_GROUP_ID></ARTICLE_TO_CATALOGGROUP_MAP>';
    }
}
