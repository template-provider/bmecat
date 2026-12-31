<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Tests\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use TemplateProvider\BMEcat\Tests\Characterisation\Nodes;
use TemplateProvider\BMEcat\Xml\Element;
use TemplateProvider\BMEcat\Xml\NodeMapper;
use TemplateProvider\BMEcat\Xml\Schema;
use TemplateProvider\BMEcat\Xml\StandardForm;

final class NodeMapperTest extends TestCase
{
    /**
     * StandardForm sorts by the names in Schema, so an element that is not there would be lost.
     */
    #[DataProvider('nodes')]
    public function test_the_schema_knows_everything_that_a_node_can_have(string $name): void
    {
        $element = (new NodeMapper())->map(Nodes::full($name));
        $this->check($element, '');

        self::assertSame($this->names($element), $this->names((new StandardForm())->convert($element)));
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

    private function check(Element $element, string $parent): void
    {
        $schema = new Schema();
        $name = $schema->standardName($element->name);
        $children = $schema->children($name, $parent);

        foreach ($element->children() as $child) {
            self::assertArrayHasKey($schema->standardName($child->name), $children ?? [], $name);
            $this->check($child, $name);
        }

        if (null === $children) {
            self::assertArrayHasKey($name, Schema::TEXTS);
        }
    }

    /**
     * @return list<string> sorted
     */
    private function names(Element $element): array
    {
        $names = [(new Schema())->standardName($element->name)];

        foreach ($element->children() as $child) {
            array_push($names, ...$this->names($child));
        }

        sort($names);

        return $names;
    }
}
