<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Xml;

/**
 * An element of the catalog: with a text, with other elements, or empty (null).
 *
 * Its texts can be written into every XML file: the constructor takes out what XML 1.0 does not allow. Without this, one
 * control character makes the whole catalog unreadable.
 *
 * @internal
 */
final readonly class Element
{
    private const string NOT_IN_XML = '/[^\x{9}\x{A}\x{D}\x{20}-\x{D7FF}\x{E000}-\x{FFFD}\x{10000}-\x{10FFFF}]/u';

    /** @var array<string, string> */
    public array $attributes;

    /** @var null|list<self>|string */
    public null|array|string $content;

    /**
     * @param array<string, string> $attributes
     * @param null|list<self>|string $content
     * @param bool $isCdata whether the text is written as a CDATA section
     */
    public function __construct(public string $name, array $attributes = [], null|array|string $content = null, public bool $isCdata = false)
    {
        $this->attributes = array_map($this->clean(...), $attributes);
        $this->content = \is_string($content) ? $this->clean($content) : $content;
    }

    /**
     * @return list<self>
     */
    public function children(): array
    {
        return \is_array($this->content) ? $this->content : [];
    }

    public function text(): string
    {
        return \is_string($this->content) ? $this->content : '';
    }

    /**
     * The text of the first child with this name.
     */
    public function textOf(string $name): string
    {
        foreach ($this->children() as $child) {
            if ($name === $child->name) {
                return $child->text();
            }
        }

        return '';
    }

    /**
     * Blanks do not count.
     */
    public function isEmpty(): bool
    {
        return [] === $this->children() && '' === trim($this->text());
    }

    private function clean(string $text): string
    {
        return (string) preg_replace(self::NOT_IN_XML, '', mb_scrub($text, 'UTF-8'));
    }
}
