<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Tests\Characterisation;

use PHPUnit\Framework\TestCase;
use TemplateProvider\BMEcat\DocumentBuilder;
use TemplateProvider\BMEcat\Node\ArticleFeature;
use TemplateProvider\BMEcat\Node\ArticlePrice;
use TemplateProvider\BMEcat\Node\FeatureValue;
use TemplateProvider\BMEcat\Node\Keyword;
use TemplateProvider\BMEcat\Node\NodeInterface;
use TemplateProvider\BMEcat\Node\SpecialTreatmentClass;
use TemplateProvider\BMEcat\OutputFormat;
use Throwable;

/**
 * Odd texts, numbers and features in OutputFormat::Version1, compared with version 1.2.0.
 *
 * Fixtures/3.0.0/edge-cases.json lists the only ones that differ, all of them on purpose:
 *
 * - Characters that XML does not allow are removed, and bytes that are not UTF-8 become a question mark. In a text they
 *   made the file unreadable; in an attribute libxml replaced some of them, and a null byte cut off the rest.
 * - Numbers have no exponent, and what is not a number is refused.
 * - A feature with variants and a value has written neither of them. Now it writes the variants.
 */
final class EdgeCasesTest extends TestCase
{
    public function test_they_are_the_same_or_differ_on_purpose(): void
    {
        $old = self::read('1.2.0');
        $new = self::read('3.0.0');
        $actual = self::cases();

        self::assertCount(67, $old);
        self::assertCount(25, $new);
        self::assertSame(array_replace($old, $new), $actual);

        foreach ($new as $name => $xml) {
            self::assertNotSame($old[$name], $xml, $name);
        }
    }

    /**
     * @return array<string, string>
     */
    private static function cases(): array
    {
        $cases = [];

        foreach (['', '0', ' ', 'a]]>b', ']]>', "a\r\nb", "a\tb", "\u{a0}", "\u{FFFD}", "\u{85}\u{2028}", "\u{7F}", '<b>&amp;&', "a\x01b", "\x0b", "\xff\xfeb", "ab\0cd", "\u{FFFE}x", "\xED\xA0\x80x"] as $text) {
            $keyword = new Keyword();
            $keyword->setValue($text);
            $cases['text ' . bin2hex($text)] = self::write($keyword);

            $class = new SpecialTreatmentClass();
            $class->setType($text);
            $class->setValue('v');
            $cases['attr ' . bin2hex($text)] = self::write($class);
        }

        foreach ([0.0, -0.0, 4.0, 0.1 + 0.2, 1 / 3, 0.0001, 0.00001, 0.000012345, 1.5e-7, 123456789012.345, 1e14, 1e15, 1.5e15, 123456789012345678.0, 1e22, -1e-5, NAN, INF, -INF] as $number) {
            $price = new ArticlePrice();
            $price->setPrice($number);
            $cases['num ' . var_export($number, true)] = self::write($price);
        }

        $value = new FeatureValue();
        $value->setValue('V');

        foreach ([null, '', '0', 'text'] as $variants) {
            foreach ([null, [], [$value]] as $values) {
                $feature = new ArticleFeature();
                $feature->setName('n');
                $feature->setVariants($variants);
                $feature->setValue($values);
                $cases['feature variants=' . json_encode($variants) . ' value=' . (null === $values ? 'null' : \count($values))] = self::write($feature);
            }
        }

        return $cases;
    }

    /**
     * In one line and without the XML declaration, or the exception.
     */
    private static function write(NodeInterface $node): string
    {
        try {
            $xml = DocumentBuilder::create()->setFormat(OutputFormat::Version1)->setDocument($node)->toString();
        } catch (Throwable $e) {
            return $e::class . ': ' . $e->getMessage();
        }

        return (string) preg_replace(['/^<\?xml.*\n/', '/\n\s*/'], '', $xml);
    }

    /**
     * @return array<string, string>
     */
    private static function read(string $version): array
    {
        $cases = [];
        $json = json_decode((string) file_get_contents(__DIR__ . '/../Fixtures/' . $version . '/edge-cases.json'), true, 512, JSON_THROW_ON_ERROR);
        self::assertIsArray($json);

        foreach ($json as $name => $xml) {
            self::assertIsString($xml);
            $cases[(string) $name] = $xml;
        }

        return $cases;
    }
}
