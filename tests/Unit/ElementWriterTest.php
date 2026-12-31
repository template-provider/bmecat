<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Tests\Unit;

use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;
use TemplateProvider\BMEcat\Exception\WriteException;
use TemplateProvider\BMEcat\Xml\Element;
use TemplateProvider\BMEcat\Xml\ElementWriter;
use XMLWriter;

final class ElementWriterTest extends TestCase
{
    public function test_it_writes_piece_by_piece(): void
    {
        $writer = new ElementWriter();
        $writer->open(new Element('A', ['x' => '<"&>', 'y' => '']));
        $writer->write(new Element('B', [], 'a]]>b', true));
        $first = $writer->take();
        $writer->write(new Element('C', [], [new Element('D', [], '1 < 2'), new Element('E'), new Element('F', [], '', true)]));
        $writer->close();
        $writer->finish();

        self::assertSame(<<<'XML'
            <?xml version="1.0" encoding="UTF-8"?>
            <A x="&lt;&quot;&amp;&gt;" y="">
              <B><![CDATA[a]]]]><![CDATA[>b]]></B>

            XML, $first);
        self::assertSame(<<<'XML'
              <C>
                <D>1 &lt; 2</D>
                <E/>
                <F><![CDATA[]]></F>
              </C>
            </A>

            XML, $writer->take());
        self::assertSame('', $writer->take());
    }

    public function test_an_element_that_was_not_closed(): void
    {
        $writer = new ElementWriter();
        $writer->open(new Element('A'));

        $this->expectException(WriteException::class);
        $writer->finish();
    }

    public function test_closing_more_than_was_opened(): void
    {
        $writer = new ElementWriter();
        $writer->write(new Element('A'));

        $this->expectException(WriteException::class);
        $writer->close();
    }

    #[TestWith(['openMemory'])]
    #[TestWith(['setIndent'])]
    #[TestWith(['setIndentString'])]
    #[TestWith(['startDocument'])]
    #[TestWith(['startElement'])]
    #[TestWith(['writeAttribute'])]
    #[TestWith(['writeCdata'])]
    #[TestWith(['text'])]
    #[TestWith(['endElement'])]
    #[TestWith(['endDocument'])]
    public function test_an_error_of_xmlwriter_does_not_stay_unnoticed(string $failing): void
    {
        $xml = self::createStub(XMLWriter::class);

        foreach (['openMemory', 'setIndent', 'setIndentString', 'startDocument', 'startElement', 'writeAttribute', 'writeCdata', 'text', 'endElement', 'endDocument'] as $method) {
            $xml->method($method)->willReturn($method !== $failing);
        }

        $this->expectException(WriteException::class);
        $this->expectExceptionMessage('XMLWriter could not write the catalog.');
        $writer = new ElementWriter($xml);
        $writer->write(new Element('A', ['x' => '1'], [new Element('B', [], '1'), new Element('C', [], '1', true)]));
        $writer->finish();
    }
}
