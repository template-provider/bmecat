<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Tests\Unit;

use BackedEnum;
use Closure;
use DateTimeImmutable;
use DateTimeZone;
use LogicException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use ReflectionMethod;
use ReflectionNamedType;
use ReflectionUnionType;
use TemplateProvider\BMEcat\DocumentBuilder;
use TemplateProvider\BMEcat\Node\Address;
use TemplateProvider\BMEcat\Node\Agreement;
use TemplateProvider\BMEcat\Node\ArticleDetails;
use TemplateProvider\BMEcat\Node\ArticleFeatures;
use TemplateProvider\BMEcat\Node\ArticlePrice;
use TemplateProvider\BMEcat\Node\ArticlePriceDetail;
use TemplateProvider\BMEcat\Node\ArticleStatus;
use TemplateProvider\BMEcat\Node\Buyer;
use TemplateProvider\BMEcat\Node\BuyerAid;
use TemplateProvider\BMEcat\Node\DateTime;
use TemplateProvider\BMEcat\Node\Document;
use TemplateProvider\BMEcat\Node\Header;
use TemplateProvider\BMEcat\Node\Keyword;
use TemplateProvider\BMEcat\Node\Mime;
use TemplateProvider\BMEcat\Node\NewCatalog;
use TemplateProvider\BMEcat\Node\NewCatalogArticle;
use TemplateProvider\BMEcat\Node\NodeInterface;
use TemplateProvider\BMEcat\Node\SpecialTreatmentClass;
use TemplateProvider\BMEcat\Node\Supplier;
use TemplateProvider\BMEcat\Node\UpdatePrices;
use TemplateProvider\BMEcat\Node\UpdatePricesArticle;
use TemplateProvider\BMEcat\Node\UpdateProducts;
use TemplateProvider\BMEcat\Node\UpdateProductsArticle;
use TemplateProvider\BMEcat\Type\DateTimeType;
use TemplateProvider\BMEcat\Type\PartnerIdType;

final class NodeTest extends TestCase
{
    /**
     * @param class-string<NodeInterface> $class
     */
    #[DataProvider('properties')]
    public function test_a_getter_returns_what_the_setter_got(string $class, string $property): void
    {
        $node = self::create($class);
        $setter = new ReflectionMethod($node, 'set' . $property);
        $getter = new ReflectionMethod($node, (method_exists($node, 'get' . $property) ? 'get' : 'is') . $property);
        $type = $setter->getParameters()[0]->getType();
        self::assertTrue($getter->isPublic());
        self::assertTrue($setter->isPublic());

        foreach ($type instanceof ReflectionUnionType ? $type->getTypes() : [$type] as $option) {
            self::assertInstanceOf(ReflectionNamedType::class, $option);
            $value = self::value($option->getName());
            $setter->invoke($node, $value);
            self::assertSame($value instanceof BackedEnum ? $value->value : $value, $getter->invoke($node));

            if ($option->allowsNull()) {
                $setter->invoke($node, null);
                self::assertNull($getter->invoke($node));
            }
        }
    }

    /**
     * @return iterable<string, array{class-string<NodeInterface>, string}>
     */
    public static function properties(): iterable
    {
        foreach (scandir(__DIR__ . '/../../src/TemplateProvider/BMEcat/Node') as $file) {
            $name = basename($file, '.php');
            $class = 'TemplateProvider\BMEcat\Node\\' . $name;

            // everything but "." and ".."
            if (is_a($class, NodeInterface::class, true)) {
                foreach (self::setters($class) as $property) {
                    yield $name . '::set' . $property => [$class, $property];
                }
            }
        }
    }

    public function test_adding_to_a_list(): void
    {
        $details = new ArticleDetails();
        $new = new NewCatalogArticle('1');
        $changed = new UpdateProductsArticle();
        $priced = new UpdatePricesArticle();

        self::assertAdds(new BuyerAid(), $details->addBuyerAid(...), $details->getBuyerAids(...));
        self::assertAdds(new SpecialTreatmentClass(), $details->addSpecialTreatmentClass(...), $details->getSpecialTreatmentClasses(...));
        self::assertAdds(new Keyword(), $details->addKeyword(...), $details->getKeywords(...));
        self::assertAdds(new ArticleStatus(), $details->addArticleStatus(...), $details->getArticleStatus(...));
        self::assertAdds(new ArticleFeatures(), $new->addFeatures(...), $new->getFeatures(...));
        self::assertAdds(new ArticlePrice(), $new->addPrice(...), $new->getPrices(...));
        self::assertAdds(new ArticlePriceDetail(), $new->addPriceDetail(...), $new->getPriceDetails(...));
        self::assertAdds(new Mime(), $new->addMime(...), $new->getMimes(...));
        self::assertAdds(new ArticlePrice(), $changed->addPrice(...), $changed->getPrices(...));
        self::assertAdds(new ArticlePriceDetail(), $changed->addPriceDetail(...), $changed->getPriceDetails(...));
        self::assertAdds(new ArticlePrice(), $priced->addPrice(...), $priced->getPrices(...));
        self::assertAdds(new ArticlePriceDetail(), $priced->addPriceDetail(...), $priced->getPriceDetails(...));
    }

    public function test_a_header_without_agreements(): void
    {
        self::assertSame([], (new Header())->getAgreements());
    }

    public function test_the_type_of_a_supplier_number(): void
    {
        $supplier = new Supplier();
        self::assertNull($supplier->getIdType());

        $supplier->setId('1');
        self::assertNull($supplier->getIdType());

        $supplier->setId('1', PartnerIdType::Duns);
        self::assertSame('duns', $supplier->getIdType());

        $supplier->setId('1', 'own');
        self::assertSame('own', $supplier->getIdType());
    }

    public function test_the_type_of_an_address_follows_its_place(): void
    {
        $address = new Address();
        $address->setCity('Example City');
        $supplier = new Supplier();
        $supplier->setAddress($address);
        $buyer = new Buyer();
        $buyer->setAddress($address);
        $header = new Header();
        $header->setSupplier($supplier);
        $header->setBuyer($buyer);

        self::assertSame(['buyer', 'supplier'], self::types($header, 'ADDRESS'));
        self::assertSame('buyer', $address->getType());

        $address->setType('own');
        self::assertSame(['own', 'own'], self::types($header, 'ADDRESS'));
    }

    public function test_the_type_of_a_date_follows_its_place(): void
    {
        $date = new DateTime();
        $agreement = new Agreement();
        self::assertSame([], self::types($agreement, 'DATETIME'));

        $agreement->setDateTimeStart($date);
        $agreement->setDateTimeEnd($date);
        self::assertSame(['agreement_start_date', 'agreement_end_date'], self::types($agreement, 'DATETIME'));
        self::assertSame('generation_date', $date->getType());

        $price = new ArticlePriceDetail();
        $price->setDateTimeStart($date);
        $price->setDateTimeEnd($date);
        self::assertSame(['valid_start_date', 'valid_end_date'], self::types($price, 'DATETIME'));
        self::assertSame(['generation_date'], self::types($date, 'DATETIME'));

        $date->setType(DateTimeType::ValidEnd);
        self::assertSame(['valid_end_date', 'valid_end_date'], self::types($agreement, 'DATETIME'));
    }

    public function test_a_date_from_php(): void
    {
        $date = new DateTime();
        $date->setDateTime(new DateTimeImmutable('2024-02-03 04:05:06', new DateTimeZone('-05:30')));

        self::assertSame(['2024-02-03', '04:05:06', '-05:30'], [$date->getDate(), $date->getTime(), $date->getTimezone()]);
    }

    public function test_a_document_has_one_transaction(): void
    {
        $document = new Document();
        self::assertFalse($document->hasHeader());
        $document->setHeader(new Header());
        self::assertTrue($document->hasHeader());

        $document->setNewCatalog(new NewCatalog());
        $document->setUpdateProducts(new UpdateProducts());
        $document->setUpdatePrices(new UpdatePrices());

        self::assertSame(
            ['The document has no new catalog.', 'The document has no update of products.', null],
            self::errors($document->getNewCatalog(...), $document->getUpdateProducts(...), $document->getUpdatePrices(...)),
        );

        $document->setNewCatalog(new NewCatalog());
        self::assertSame(
            [null, 'The document has no update of products.', 'The document has no update of prices.'],
            self::errors($document->getNewCatalog(...), $document->getUpdateProducts(...), $document->getUpdatePrices(...)),
        );
    }

    /**
     * @param class-string<NodeInterface> $class
     *
     * @return iterable<string>
     */
    private static function setters(string $class): iterable
    {
        foreach ((new ReflectionClass($class))->getMethods() as $method) {
            // DateTime::setDateTime() sets three properties at once, see test_a_date_from_php()
            if (str_starts_with($method->name, 'set') && [DateTime::class, 'setDateTime'] !== [$class, $method->name]) {
                yield substr($method->name, 3);
            }
        }
    }

    /**
     * @template T of NodeInterface
     *
     * @param T $node
     * @param Closure(T): void $add
     * @param Closure(): mixed $get
     */
    private static function assertAdds(NodeInterface $node, Closure $add, Closure $get): void
    {
        $second = clone $node;
        $add($node);
        $add($second);

        self::assertSame([$node, $second], $get());
    }

    /**
     * @return list<string>
     */
    private static function types(NodeInterface $node, string $element): array
    {
        preg_match_all('/<' . $element . ' type="([^"]*)"/', DocumentBuilder::create()->setDocument($node)->toString(), $matches);

        return $matches[1];
    }

    /**
     * @param Closure(): mixed ...$getters
     *
     * @return list<null|string>
     */
    private static function errors(Closure ...$getters): array
    {
        return array_map(static function (Closure $getter): ?string {
            try {
                $getter();

                return null;
            } catch (LogicException $e) {
                return $e->getMessage();
            }
        }, array_values($getters));
    }

    /**
     * @param class-string $class
     */
    private static function create(string $class): object
    {
        return NewCatalogArticle::class === $class ? new NewCatalogArticle('1') : new $class();
    }

    private static function value(string $type): mixed
    {
        return match ($type) {
            'array' => [new Keyword()],
            'bool' => true,
            'float' => 1.5,
            'int' => 7,
            'null' => null,
            'string' => 'text',
            default => is_subclass_of($type, BackedEnum::class) ? $type::cases()[0] : self::create(class_exists($type) ? $type : self::fail($type)),
        };
    }
}
