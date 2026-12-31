<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Tests\Characterisation;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionMethod;
use ReflectionNamedType;
use ReflectionType;
use ReflectionUnionType;

/**
 * Every public method of a node in 1.2.0 still exists, takes the same arguments and returns the same types.
 */
final class ApiTest extends TestCase
{
    #[DataProvider('methods')]
    public function test_methods_are_compatible(string $class, string $method, string $signature): void
    {
        $reflection = new ReflectionMethod('TemplateProvider\BMEcat\Node\\' . $class, $method);
        self::assertTrue($reflection->isPublic());
        self::assertSame(1, preg_match('/^\((.*)\)(?:: (.+))?$/', $signature, $old));

        self::assertLessThanOrEqual('' === $old[1] ? 0 : 1, $reflection->getNumberOfRequiredParameters());

        if ('' !== $old[1]) {
            self::assertSame([], array_diff(self::split($old[1]), self::types($reflection->getParameters()[0]->getType())));
        }

        if (isset($old[2])) {
            self::assertSame([], array_diff(self::types($reflection->getReturnType()), self::split($old[2])));
        }
    }

    /**
     * @return iterable<string, array{string, string, string}>
     */
    public static function methods(): iterable
    {
        foreach (Nodes::api() as $class => $methods) {
            foreach ($methods as $method => $signature) {
                yield $class . '::' . $method => [$class, $method, $signature];
            }
        }
    }

    /**
     * @return list<string>
     */
    private static function split(string $type): array
    {
        return str_starts_with($type, '?') ? [substr($type, 1), 'null'] : [$type];
    }

    /**
     * @return list<string>
     */
    private static function types(?ReflectionType $type): array
    {
        if ($type instanceof ReflectionUnionType) {
            return array_merge(...array_map(self::types(...), $type->getTypes()));
        }

        self::assertInstanceOf(ReflectionNamedType::class, $type);

        return $type->allowsNull() && 'null' !== $type->getName() ? [$type->getName(), 'null'] : [$type->getName()];
    }
}
