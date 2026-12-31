<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Tests\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use TemplateProvider\BMEcat\Exception\InvalidSetterException;
use TemplateProvider\BMEcat\Exception\UnknownKeyException;
use TemplateProvider\BMEcat\Node\Address;
use TemplateProvider\BMEcat\Node\Buyer;
use TemplateProvider\BMEcat\Node\Keyword;
use TemplateProvider\BMEcat\Node\NodeInterface;
use TemplateProvider\BMEcat\NodeBuilder;

final class NodeBuilderTest extends TestCase
{
    public function test_arrays_become_nodes(): void
    {
        $buyer = new Buyer();

        self::assertSame($buyer, NodeBuilder::fromArray(['name' => 'Buyer', 'address' => ['address_remarks' => 'one', 'zipbox' => '2']], $buyer));
        self::assertSame('Buyer', $buyer->getName());
        self::assertSame('one', $buyer->getAddress()?->getAddressRemarks());
        self::assertSame('2', $buyer->getAddress()->getZipbox());
    }

    public function test_keys_may_be_in_camel_case(): void
    {
        self::assertSame('one', NodeBuilder::fromArray(['addressRemarks' => 'one'], new Address())->getAddressRemarks());
    }

    public function test_null_is_passed_on(): void
    {
        $buyer = new Buyer();
        $buyer->setAddress(new Address());

        self::assertNull(NodeBuilder::fromArray(['address' => null], $buyer)->getAddress());
    }

    public function test_an_array_is_passed_on_where_one_is_expected(): void
    {
        $node = new class implements NodeInterface {
            /** @var array<mixed> */
            public array $list = [];

            public null|bool|Keyword $keyword = null;

            /**
             * @param array<mixed> $list
             */
            public function setList(array $list): void
            {
                $this->list = $list;
            }

            public function setKeyword(null|bool|Keyword $keyword): void
            {
                $this->keyword = $keyword;
            }
        };

        NodeBuilder::fromArray(['list' => ['a', 'b'], 'keyword' => ['value' => 'screw']], $node);

        self::assertSame(['a', 'b'], $node->list);
        self::assertInstanceOf(Keyword::class, $node->keyword);
        self::assertSame('screw', $node->keyword->getValue());
    }

    #[DataProvider('unknown_keys')]
    public function test_unknown_keys_are_refused(int|string $key): void
    {
        $this->expectException(UnknownKeyException::class);
        $this->expectExceptionMessage('There is no setter for the property ' . $key . ' in the class ' . Buyer::class);
        NodeBuilder::fromArray([$key => 'a'], new Buyer());
    }

    /**
     * @return iterable<string, array{int|string}>
     */
    public static function unknown_keys(): iterable
    {
        yield 'name' => ['colour'];

        yield 'list' => [0];
    }

    public function test_a_setter_that_is_not_public_is_unknown(): void
    {
        $node = new class implements NodeInterface {};

        $this->expectException(UnknownKeyException::class);
        NodeBuilder::fromArray(['secret' => 'a'], $node);
    }

    public function test_a_setter_needs_an_argument(): void
    {
        $node = new class implements NodeInterface {
            public function setNothing(): void {}
        };

        $this->expectException(InvalidSetterException::class);
        $this->expectExceptionMessage('The setter for the property nothing in the class ' . $node::class . ' must have exactly one argument.');
        NodeBuilder::fromArray(['nothing' => []], $node);
    }

    public function test_the_argument_needs_a_type(): void
    {
        $node = new class implements NodeInterface {
            /**
             * @param mixed $value
             */
            public function setUntyped($value): void {}
        };

        $this->expectException(InvalidSetterException::class);
        $this->expectExceptionMessage('The setter for the property untyped in the class ' . $node::class . ' must have exactly one argument and this argument must have a type hint.');
        NodeBuilder::fromArray(['untyped' => []], $node);
    }
}
