<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Validation;

use TemplateProvider\BMEcat\Xml\Element;

/**
 * Within a whole catalog, numbers are unique, and an article is only assigned to a group that exists.
 *
 * @internal
 */
final class References
{
    /** @var list<Violation> */
    private array $violations = [];

    /** @var array<string, array<array-key, true>> what was seen so far, by the path of its element */
    private array $known = [];

    /**
     * @param Element $catalog in the standard form, so with the articles and groups before the assignments
     * @param string $path that of the catalog
     */
    public function __construct(private readonly Element $catalog, private readonly string $path) {}

    /**
     * @return list<Violation>
     */
    public function check(): array
    {
        $this->violations = [];
        $this->known = [];

        foreach ($this->catalog->children() as $child) {
            if ('ARTICLE' === $child->name) {
                $this->checkUnique('ARTICLE/SUPPLIER_AID', $child->textOf('SUPPLIER_AID'));
            } elseif ('CATALOG_GROUP_SYSTEM' === $child->name) {
                $this->checkGroups($child);
            } elseif ('ARTICLE_TO_CATALOGGROUP_MAP' === $child->name) {
                $this->checkMap($child->textOf('ART_ID'), $child->textOf('CATALOG_GROUP_ID'));
            }
        }

        return $this->violations;
    }

    private function checkGroups(Element $system): void
    {
        foreach ($system->children() as $child) {
            if ('CATALOG_STRUCTURE' === $child->name) {
                $this->checkUnique('CATALOG_GROUP_SYSTEM/CATALOG_STRUCTURE/GROUP_ID', $child->textOf('GROUP_ID'));
            }
        }
    }

    private function checkMap(string $article, string $group): void
    {
        $this->checkUnique('ARTICLE_TO_CATALOGGROUP_MAP', $article . '" in group "' . $group);

        if (!($this->known['ARTICLE/SUPPLIER_AID'][$article] ?? false)) {
            $this->add('ARTICLE_TO_CATALOGGROUP_MAP/ART_ID', 'is "' . $article . '", which is not an article of this catalog.');
        }

        if (!($this->known['CATALOG_GROUP_SYSTEM/CATALOG_STRUCTURE/GROUP_ID'][$group] ?? false)) {
            $this->add('ARTICLE_TO_CATALOGGROUP_MAP/CATALOG_GROUP_ID', 'is "' . $group . '", which is not a group of this catalog.');
        }
    }

    private function checkUnique(string $path, string $value): void
    {
        if ($this->known[$path][$value] ?? false) {
            $this->add($path, 'is used twice: "' . $value . '".');
        }

        $this->known[$path][$value] = true;
    }

    private function add(string $path, string $message): void
    {
        $this->violations[] = new Violation($this->path . '/' . $path, $message);
    }
}
