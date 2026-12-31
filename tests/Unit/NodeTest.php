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
use TemplateProvider\BMEcat\Node\Address;
use TemplateProvider\BMEcat\Node\Agreement;
use TemplateProvider\BMEcat\Node\ArticleDetails;
use TemplateProvider\BMEcat\Node\ArticleStatus;
use TemplateProvider\BMEcat\Node\DateTime;
use TemplateProvider\BMEcat\Node\Document;
use TemplateProvider\BMEcat\Node\Header;
use TemplateProvider\BMEcat\Node\Keyword;
use TemplateProvider\BMEcat\Node\NewCatalog;
use TemplateProvider\BMEcat\Node\NewCatalogArticle;
use TemplateProvider\BMEcat\Node\NodeInterface;
use TemplateProvider\BMEcat\Node\Supplier;
use TemplateProvider\BMEcat\Node\UpdatePrices;
use TemplateProvider\BMEcat\Node\UpdateProducts;
use TemplateProvider\BMEcat\Type\AddressType;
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
            if (!str_ends_with($file, '.php')) {
                continue;
            }

            /** @var class-string<NodeInterface> $class */
            $class = 'TemplateProvider\BMEcat\Node\\' . basename($file, '.php');

            foreach ((new ReflectionClass($class))->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
                if (str_starts_with($method->name, 'set')) {
                    yield basename($file, '.php') . '::' . $method->name => [$class, substr($method->name, 3)];
                }
            }
        }
    }

    public function test_adding_to_a_list(): void
    {
        $status = new ArticleStatus();
        $keyword = new Keyword();
        $details = new ArticleDetails();
        $details->addArticleStatus($status);
        $details->addArticleStatus($status);
        $details->addKeyword($keyword);

        self::assertSame([$status, $status], $details->getArticleStatus());
        self::assertSame([$keyword], $details->getKeywords());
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
        $supplier = new Supplier();
        self::assertNull($supplier->serializeAddress());

        $supplier->setAddress($address);
        $address->setCity('Example City');

        self::assertSame('supplier', $supplier->serializeAddress()?->getType());
        self::assertSame('Example City', $supplier->serializeAddress()->getCity());
        self::assertSame('buyer', $address->getType());

        $address->setType('own');
        self::assertSame('own', $supplier->serializeAddress()->getType());
        self::assertSame('own', $address->as(AddressType::Supplier)->getType());
    }

    public function test_the_type_of_a_date_follows_its_place(): void
    {
        $date = new DateTime();
        $agreement = new Agreement();
        self::assertNull($agreement->serializeDateTimeStart());
        self::assertNull($agreement->serializeDateTimeEnd());

        $agreement->setDateTimeStart($date);
        $agreement->setDateTimeEnd($date);
        self::assertSame('agreement_start_date', $agreement->serializeDateTimeStart()?->getType());
        self::assertSame('agreement_end_date', $agreement->serializeDateTimeEnd()?->getType());
        self::assertSame('generation_date', $date->getType());

        $date->setType(DateTimeType::ValidEnd);
        self::assertSame('valid_end_date', $agreement->serializeDateTimeStart()->getType());
    }

    public function test_a_date_from_php(): void
    {
        $date = DateTime::fromDateTime(new DateTimeImmutable('2024-02-03 04:05:06', new DateTimeZone('-05:30')));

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
