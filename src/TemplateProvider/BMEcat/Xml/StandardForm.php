<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Xml;

/**
 * Brings elements from the form of 1.x into the one that BMEcat 1.2 defines.
 *
 * @internal
 */
final readonly class StandardForm
{
    /**
     * @param bool $keepIncomplete whether an element stays that says something but lacks its text, so that the validation can report it
     */
    public function __construct(private bool $keepIncomplete = false, private Schema $schema = new Schema()) {}

    /**
     * @param string $parent the name of the element that $element belongs into
     */
    public function convert(Element $element, string $parent = ''): Element
    {
        $name = $this->schema->standardName($element->name);
        $attributes = array_diff_key($element->attributes, Schema::HINTS);
        $rules = $this->schema->children($name, $parent);

        if (null === $rules) {
            $content = $this->number($name, $element->content);

            // most of them need no change
            return $name === $element->name && $content === $element->content ? $element : new Element($name, $attributes, $content, $element->isCdata);
        }

        // a text where BMEcat wants elements, as in VARIANTS, stays: the validation reports what is missing
        if (\is_string($element->content)) {
            return $element;
        }

        // elements of the same name keep their order
        $children = array_fill_keys(array_keys($rules), []);

        foreach ($element->children() as $child) {
            $child = $this->convert($child, $name);

            if (!$this->isSuperfluous($child, $rules[$child->name])) {
                $children[$child->name][] = $child;
            }
        }

        return new Element($name, $attributes, array_merge(...array_values($children)));
    }

    /**
     * Nothing may be empty. Required elements stay, so that the validation can report them.
     */
    private function isSuperfluous(Element $element, string $occurrence): bool
    {
        if ('MIME' === $element->name) {
            // the source itself is always among the children
            return '' === trim($element->textOf('MIME_SOURCE')) && (!$this->keepIncomplete || 1 >= \count($element->children()));
        }

        // a catalog without articles is still a catalog
        return \in_array($occurrence, ['?', '*'], true)
            && !str_starts_with($element->name, 'T_')
            && $element->isEmpty()
            && (!$this->keepIncomplete || [] === $element->attributes);
    }

    /**
     * Receivers want whole numbers for quantities and days, and "4" is the same number as "4.0".
     *
     * @param null|list<Element>|string $content
     *
     * @return null|list<Element>|string
     */
    private function number(string $name, null|array|string $content): null|array|string
    {
        return \is_string($content) && 'number' === $this->schema->rule($name) && str_ends_with($content, '.0') ? substr($content, 0, -2) : $content;
    }
}
