<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Tests\Unit;

use PHPUnit\Framework\TestCase;
use TemplateProvider\BMEcat\Xml\Element;

final class ElementTest extends TestCase
{
    public function test_its_texts_can_be_written_into_xml(): void
    {
        $element = new Element('A', ['type' => "x\0y\xFF"], "a\x1Fb\u{FFFE}");

        self::assertSame(['type' => 'xy?'], $element->attributes);
        self::assertSame('ab', $element->text());
        self::assertSame([], $element->children());
        self::assertFalse($element->isCdata);
    }

    public function test_it_finds_the_text_of_a_child(): void
    {
        $element = new Element('A', [], [new Element('B', [], 'first'), new Element('C', [], 'other'), new Element('C', [], 'second')]);

        self::assertSame('other', $element->textOf('C'));
        self::assertSame('', $element->textOf('D'));
        self::assertSame('', $element->text());
        self::assertCount(3, $element->children());
    }

    public function test_when_it_is_empty(): void
    {
        self::assertTrue((new Element('A'))->isEmpty());
        self::assertTrue((new Element('A', ['type' => 'x'], []))->isEmpty());
        self::assertTrue((new Element('A', [], " \n"))->isEmpty());
        self::assertFalse((new Element('A', [], '0'))->isEmpty());
        self::assertFalse((new Element('A', [], [new Element('B')]))->isEmpty());
    }
}
