<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Validation;

use DOMElement;
use TemplateProvider\BMEcat\Xml\Schema;

/**
 * Compares elements with the rules of BMEcat 1.2. The normalizer has already taken care of their order.
 *
 * @internal
 */
final class Validator
{
    /** @var list<Violation> */
    private array $violations = [];

    private ?string $supplierAid = null;

    /**
     * @param string $parent the name of the element that $element belongs into
     *
     * @return list<Violation>
     */
    public function validate(DOMElement $element, string $parent = ''): array
    {
        $this->violations = [];
        $this->supplierAid = null;
        $this->check($element, $parent, $element->tagName);

        return $this->violations;
    }

    private function check(DOMElement $element, string $parent, string $path): void
    {
        if ('ARTICLE' === $element->tagName) {
            $this->supplierAid = $this->text($element, 'SUPPLIER_AID');
        }

        $this->checkAttributes($element, $parent, $path);
        $rules = Schema::find(Schema::CHILDREN, $element->tagName, $parent);

        if (null === $rules) {
            $this->add($path, $this->error($element->textContent, Schema::TEXTS[$element->tagName] ?? null));
        } else {
            $this->checkChildren($element, $rules, $path);
        }

        if ('T_NEW_CATALOG' === $element->tagName) {
            $this->checkReferences($element, $path);
        }

        if ('ARTICLE' === $element->tagName) {
            $this->supplierAid = null;
        }
    }

    /**
     * @param array<string, '*'|'+'|'1'|'?'> $rules
     */
    private function checkChildren(DOMElement $element, array $rules, string $path): void
    {
        $count = array_fill_keys(array_keys($rules), 0);

        foreach ($this->children($element) as $child) {
            $name = $child->tagName;

            if (!isset($rules[$name])) {
                $this->add($path . '/' . $name, 'is not part of BMEcat 1.2.');

                continue;
            }

            ++$count[$name];
            $this->check($child, $element->tagName, $path . '/' . $name);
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
    private function checkAlternatives(DOMElement $element, array $count, string $path): void
    {
        [$names, $required] = Schema::ALTERNATIVES[$element->tagName] ?? [[], false];
        $used = array_filter($names, static fn (string $name): bool => 0 < $count[$name]);

        if (1 < \count($used)) {
            $this->add($path, 'has ' . implode(' and ', $used) . ', only one of them is allowed.');
        }

        if ($required && [] === $used) {
            $this->add($path, 'needs one of ' . implode(', ', $names) . '.');
        }
    }

    private function checkAttributes(DOMElement $element, string $parent, string $path): void
    {
        foreach (Schema::find(Schema::ATTRIBUTES, $element->tagName, $parent) ?? [] as $name => [$required, $rule]) {
            if ($element->hasAttribute($name)) {
                $this->add($path . '/@' . $name, $this->error($element->getAttribute($name), $rule));
            } elseif ($required) {
                $this->add($path . '/@' . $name, 'is missing.');
            }
        }
    }

    /**
     * @param null|int|list<string>|string $rule see Schema::TEXTS
     *
     * @return null|string null if there is none
     */
    private function error(string $text, null|array|int|string $rule): ?string
    {
        $length = mb_strlen($text, 'UTF-8');
        $shown = '"' . mb_substr($text, 0, 40, 'UTF-8') . (40 < $length ? '...' : '') . '"';

        return match (true) {
            null === $rule => null,
            '' === trim($text) => 'is empty.',
            \is_int($rule) => $length <= $rule ? null : 'has ' . $length . ' characters, ' . $rule . ' are allowed: ' . $shown . '.',
            \is_array($rule) => \in_array($text, $rule, true) ? null : 'is ' . $shown . ', allowed are ' . implode(', ', $rule) . '.',
            1 !== preg_match(Schema::PATTERNS[$rule] ?? $rule, $text),
            'date' === $rule && !checkdate((int) substr($text, 5, 2), (int) substr($text, 8), (int) substr($text, 0, 4)) => 'is ' . $shown . ', which is not a valid ' . (isset(Schema::PATTERNS[$rule]) ? $rule : 'value') . '.',
            default => null,
        };
    }

    /**
     * Numbers are unique, and an article is only assigned to a group that exists.
     */
    private function checkReferences(DOMElement $catalog, string $path): void
    {
        $articles = [];
        $groups = [];
        $maps = [];

        foreach ($this->children($catalog) as $child) {
            if ('ARTICLE' === $child->tagName) {
                $this->unique($articles, $this->text($child, 'SUPPLIER_AID'), $path . '/ARTICLE/SUPPLIER_AID');
            }

            if ('CATALOG_GROUP_SYSTEM' === $child->tagName) {
                foreach ($this->children($child) as $group) {
                    if ('CATALOG_STRUCTURE' === $group->tagName) {
                        $this->unique($groups, $this->text($group, 'GROUP_ID'), $path . '/CATALOG_GROUP_SYSTEM/CATALOG_STRUCTURE/GROUP_ID');
                    }
                }
            }

            if ('ARTICLE_TO_CATALOGGROUP_MAP' === $child->tagName) {
                $article = $this->text($child, 'ART_ID');
                $group = $this->text($child, 'CATALOG_GROUP_ID');
                $this->unique($maps, $article . '" in group "' . $group, $path . '/ARTICLE_TO_CATALOGGROUP_MAP');

                if (!isset($articles[$article])) {
                    $this->add($path . '/ARTICLE_TO_CATALOGGROUP_MAP/ART_ID', 'is "' . $article . '", which is not an article of this catalog.');
                }

                if (!isset($groups[$group])) {
                    $this->add($path . '/ARTICLE_TO_CATALOGGROUP_MAP/CATALOG_GROUP_ID', 'is "' . $group . '", which is not a group of this catalog.');
                }
            }
        }
    }

    /**
     * @param array<array-key, true> $known
     */
    private function unique(array &$known, string $value, string $path): void
    {
        if (isset($known[$value])) {
            $this->add($path, 'is used twice: "' . $value . '".');
        }

        $known[$value] = true;
    }

    private function text(DOMElement $element, string $name): string
    {
        foreach ($this->children($element) as $child) {
            if ($name === $child->tagName) {
                return $child->textContent;
            }
        }

        return '';
    }

    /**
     * @return iterable<DOMElement>
     */
    private function children(DOMElement $element): iterable
    {
        for ($child = $element->firstElementChild; $child instanceof DOMElement; $child = $child->nextElementSibling) {
            yield $child;
        }
    }

    private function add(string $path, ?string $message): void
    {
        if (null !== $message) {
            $this->violations[] = new Violation($path, $message, $this->supplierAid);
        }
    }
}
