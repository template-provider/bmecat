<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Xml;

use DOMElement;
use DOMNode;

/**
 * Brings the elements into the form that BMEcat 1.2 defines.
 *
 * @internal
 */
final class Normalizer
{
    /**
     * @param string $parent the name of the element that $element belongs into
     */
    public function normalize(DOMElement $element, string $parent = ''): void
    {
        if ('BMECAT' === $element->tagName) {
            $this->removeSchemaHint($element);
        }

        $children = $this->normalizeChildren($element);
        $rules = Schema::find(Schema::CHILDREN, $element->tagName, $parent);

        if (null === $rules) {
            $this->normalizeNumber($element);

            return;
        }

        foreach ($children as $i => $child) {
            if ($this->isSuperfluous($child, $rules[$child->tagName] ?? '1')) {
                $child->remove();
                unset($children[$i]);
            }
        }

        $this->sort($element, $children, array_flip(array_keys($rules)));
    }

    /**
     * The hint of 1.x names the schema of XHTML, and BMEcat knows no attributes of this kind.
     */
    private function removeSchemaHint(DOMElement $element): void
    {
        foreach (iterator_to_array($element->attributes) as $attribute) {
            if (\in_array($attribute->nodeName, ['xmlns:xsi', 'xsi:noNamespaceSchemaLocation'], true)) {
                $element->removeAttributeNode($attribute);
            }
        }

        // the same prefix in a document that was read from a string
        $element->removeAttributeNS('http://www.w3.org/2001/XMLSchema-instance', 'xsi');
    }

    /**
     * @return list<DOMElement>
     */
    private function normalizeChildren(DOMElement $element): array
    {
        $children = [];

        for ($child = $element->firstElementChild; $child instanceof DOMElement; $child = $child->nextElementSibling) {
            if (isset(Schema::RENAMED[$child->tagName])) {
                $child = $this->rename($child, Schema::RENAMED[$child->tagName]);
            }

            $this->normalize($child, $element->tagName);
            $children[] = $child;
        }

        return $children;
    }

    /**
     * Nothing may be empty. Required elements stay, so that the validation can report them.
     */
    private function isSuperfluous(DOMElement $element, string $occurrence): bool
    {
        if ('MIME' === $element->tagName) {
            return !$this->has($element, 'MIME_SOURCE');
        }

        // a catalog without articles is still a catalog
        return \in_array($occurrence, ['?', '*'], true)
            && !str_starts_with($element->tagName, 'T_')
            && !$element->firstElementChild instanceof DOMElement
            && '' === trim($element->textContent);
    }

    private function has(DOMElement $element, string $name): bool
    {
        for ($child = $element->firstElementChild; $child instanceof DOMElement; $child = $child->nextElementSibling) {
            if ($name === $child->tagName && '' !== trim($child->textContent)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Elements of your own, which the standard does not know, come last.
     *
     * @param array<int, DOMElement> $children
     * @param array<string, int> $positions
     */
    private function sort(DOMElement $element, array $children, array $positions): void
    {
        $position = static fn (DOMElement $child): int => $positions[$child->tagName] ?? \count($positions);
        $sorted = $children;
        usort($sorted, static fn (DOMElement $a, DOMElement $b): int => $position($a) <=> $position($b));

        if ($sorted !== array_values($children)) {
            $element->append(...$sorted);
        }
    }

    /**
     * Receivers want whole numbers for quantities and days, and "4" is the same number as "4.0".
     */
    private function normalizeNumber(DOMElement $element): void
    {
        $text = $element->firstChild;

        if ('number' === (Schema::TEXTS[$element->tagName] ?? null) && $text instanceof DOMNode && str_ends_with((string) $text->nodeValue, '.0')) {
            $text->nodeValue = substr((string) $text->nodeValue, 0, -2);
        }
    }

    private function rename(DOMElement $element, string $name): DOMElement
    {
        $renamed = $element->ownerDocument?->createElement($name);
        \assert($renamed instanceof DOMElement);
        $renamed->append(...iterator_to_array($element->childNodes));
        $element->replaceWith($renamed);

        return $renamed;
    }
}
