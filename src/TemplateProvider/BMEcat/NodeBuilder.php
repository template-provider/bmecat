<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat;

use ReflectionMethod;
use ReflectionNamedType;
use ReflectionType;
use ReflectionUnionType;
use TemplateProvider\BMEcat\Exception\InvalidSetterException;
use TemplateProvider\BMEcat\Exception\UnknownKeyException;
use TemplateProvider\BMEcat\Node\NodeInterface;

class NodeBuilder
{
    /**
     * Calls the setter for every key. An array for a setter that expects a node becomes this node.
     *
     * @template T of NodeInterface
     *
     * @param array<array-key, mixed> $data keys such as generator_info or generatorInfo
     * @param T $instance
     *
     * @return T
     *
     * @throws InvalidSetterException
     * @throws UnknownKeyException
     */
    public static function fromArray(array $data, NodeInterface $instance): NodeInterface
    {
        foreach ($data as $name => $value) {
            $setter = 'set' . str_replace(' ', '', ucwords(str_replace('_', ' ', (string) $name)));

            $call = [$instance, $setter];

            if (!method_exists($instance, $setter) || !\is_callable($call)) {
                throw new UnknownKeyException('There is no setter for the property ' . $name . ' in the class ' . $instance::class);
            }

            $class = \is_array($value) ? self::nodeClass($instance, $setter, (string) $name) : null;
            $call(null === $class ? $value : self::fromArray($value, new $class()));
        }

        return $instance;
    }

    /**
     * @return null|class-string<NodeInterface> null if the setter takes the array as it is
     *
     * @throws InvalidSetterException
     */
    private static function nodeClass(NodeInterface $instance, string $setter, string $name): ?string
    {
        $parameter = (new ReflectionMethod($instance, $setter))->getParameters()[0] ?? null;

        if (null === $parameter) {
            throw new InvalidSetterException('The setter for the property ' . $name . ' in the class ' . $instance::class . ' must have exactly one argument.');
        }

        if (!$parameter->getType() instanceof ReflectionType) {
            throw new InvalidSetterException('The setter for the property ' . $name . ' in the class ' . $instance::class . ' must have exactly one argument and this argument must have a type hint.');
        }

        $type = $parameter->getType();

        foreach ($type instanceof ReflectionUnionType ? $type->getTypes() : [$type] as $candidate) {
            if ($candidate instanceof ReflectionNamedType && is_subclass_of($candidate->getName(), NodeInterface::class)) {
                return $candidate->getName();
            }
        }

        return null;
    }
}
