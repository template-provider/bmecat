<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Validation;

use TemplateProvider\BMEcat\Node\NodeInterface;
use TemplateProvider\BMEcat\Xml\Element;
use TemplateProvider\BMEcat\Xml\NodeMapper;
use TemplateProvider\BMEcat\Xml\Schema;
use TemplateProvider\BMEcat\Xml\StandardForm;

/**
 * Compares nodes with the rules of BMEcat 1.2, in the form in which they are written by default.
 *
 * @internal
 */
final class Validator
{
    /** @var list<Violation> */
    private array $violations = [];

    private ?string $supplierAid = null;

    public function __construct(private readonly Schema $schema = new Schema()) {}

    /**
     * @param string $parent the name of the element that $node belongs into
     *
     * @return list<Violation>
     */
    public function validate(NodeInterface $node, string $parent = ''): array
    {
        return $this->validateElement((new StandardForm(keepIncomplete: true))->convert((new NodeMapper())->map($node), $parent), $parent);
    }

    /**
     * @param Element $element in the standard form, so with elements of the standard only
     *
     * @return list<Violation>
     */
    public function validateElement(Element $element, string $parent = ''): array
    {
        $this->violations = [];
        $this->supplierAid = null;
        $this->check($element, $parent, $element->name);

        return $this->violations;
    }

    private function check(Element $element, string $parent, string $path): void
    {
        if ('ARTICLE' === $element->name) {
            $this->supplierAid = $element->textOf('SUPPLIER_AID');
        }

        $this->checkAttributes($element, $parent, $path);
        $rules = $this->schema->children($element->name, $parent);

        if (null === $rules) {
            $this->add($path, $this->error($element->text(), $this->schema->rule($element->name)));
        } else {
            $this->checkChildren($element, $rules, $path);
        }

        if ('T_NEW_CATALOG' === $element->name) {
            array_push($this->violations, ...(new References($element, $path))->check());
        }

        if ('ARTICLE' === $element->name) {
            $this->supplierAid = null;
        }
    }

    /**
     * @param array<string, '*'|'+'|'1'|'?'> $rules
     */
    private function checkChildren(Element $element, array $rules, string $path): void
    {
        $count = array_fill_keys(array_keys($rules), 0);

        foreach ($element->children() as $child) {
            $name = $child->name;

            ++$count[$name];
            $this->check($child, $element->name, $path . '/' . $name);
        }

        foreach ($rules as $name => $occurrence) {
            if (0 === $count[$name] && \in_array($occurrence, ['1', '+'], true)) {
                $this->add($path . '/' . $name, 'is missing.');
            }

            if (1 < $count[$name] && \in_array($occurrence, ['1', '?'], true)) {
                $this->add($path . '/' . $name, 'occurs ' . $count[$name] . ' times, only one is allowed.');
            }
        }

        $this->checkAlternatives($element, $count, $path);
    }

    /**
     * @param array<string, int> $count
     */
    private function checkAlternatives(Element $element, array $count, string $path): void
    {
        [$names, $required] = Schema::ALTERNATIVES[$element->name] ?? [[], false];
        $used = array_filter($names, static fn (string $name): bool => 0 < $count[$name]);

        if (1 < \count($used)) {
            $this->add($path, 'has ' . implode(' and ', $used) . ', only one of them is allowed.');
        }

        if ($required && [] === $used) {
            $this->add($path, 'needs one of ' . implode(', ', $names) . '.');
        }
    }

    private function checkAttributes(Element $element, string $parent, string $path): void
    {
        foreach ($this->schema->attributes($element->name, $parent) as $name => [$required, $rule]) {
            if (isset($element->attributes[$name])) {
                $this->add($path . '/@' . $name, $this->error($element->attributes[$name], $rule));
            } elseif ($required) {
                $this->add($path . '/@' . $name, 'is missing.');
            }
        }
    }

    /**
     * @param int|list<string>|string $rule see Schema::TEXTS
     *
     * @return null|string null if there is none
     */
    private function error(string $text, array|int|string $rule): ?string
    {
        $length = mb_strlen($text, 'UTF-8');
        $shown = '"' . mb_substr($text, 0, 40, 'UTF-8') . (40 < $length ? '...' : '') . '"';

        return match (true) {
            '' === trim($text) => 'is empty.',
            \is_int($rule) => $length <= $rule ? null : 'has ' . $length . ' characters, ' . $rule . ' are allowed: ' . $shown . '.',
            \is_array($rule) => \in_array($text, $rule, true) ? null : 'is ' . $shown . ', allowed are ' . implode(', ', $rule) . '.',
            $this->matches($text, $rule) => null,
            default => 'is ' . $shown . ', which is not a valid ' . (isset(Schema::PATTERNS[$rule]) ? $rule : 'value') . '.',
        };
    }

    /**
     * @param string $rule a pattern or the name of one in Schema::PATTERNS
     */
    private function matches(string $text, string $rule): bool
    {
        return 1 === preg_match(Schema::PATTERNS[$rule] ?? $rule, $text)
            && ('date' !== $rule || checkdate((int) substr($text, 5, 2), (int) substr($text, 8), (int) substr($text, 0, 4)));
    }

    private function add(string $path, ?string $message): void
    {
        if (null !== $message) {
            $this->violations[] = new Violation($path, $message, $this->supplierAid);
        }
    }
}
