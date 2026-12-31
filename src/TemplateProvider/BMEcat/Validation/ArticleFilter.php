<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Validation;

use Closure;
use TemplateProvider\BMEcat\Node\NewCatalogArticle;
use TemplateProvider\BMEcat\Node\UpdatePricesArticle;
use TemplateProvider\BMEcat\Node\UpdateProductsArticle;
use TemplateProvider\BMEcat\Xml\Element;

/**
 * Asks the caller about articles that differ from the standard, and remembers which numbers are in the catalog.
 *
 * @internal
 */
final class ArticleFilter
{
    /** @var array<array-key, bool> article number => whether an article with it is in the catalog */
    private array $numbers = [];

    private readonly Validator $validator;

    /**
     * @param string $transaction the name of the element that the articles belong into
     * @param null|Closure(NewCatalogArticle|UpdatePricesArticle|UpdateProductsArticle, non-empty-list<Violation>): bool $onInvalid null accepts everything unseen
     */
    public function __construct(private readonly string $transaction, private readonly ?Closure $onInvalid)
    {
        $this->validator = new Validator();
    }

    /**
     * Takes note of what is in the catalog without a question.
     */
    public function add(Element $element): void
    {
        if ('ARTICLE' === $element->name) {
            $this->numbers[$element->textOf('SUPPLIER_AID')] = true;
        }
    }

    /**
     * @param Element $element the one for this article
     */
    public function accepts(NewCatalogArticle|UpdatePricesArticle|UpdateProductsArticle $article, Element $element): bool
    {
        if (!$this->onInvalid instanceof Closure) {
            return true;
        }

        $number = $element->textOf('SUPPLIER_AID');
        $violations = $this->validator->validate($article, $this->transaction);
        $isKnown = $this->numbers[$number] ?? false;

        // an update may name an article more than once, for example to delete and to create it
        if ($isKnown && 'T_NEW_CATALOG' === $this->transaction) {
            $violations[] = new Violation('ARTICLE/SUPPLIER_AID', 'is used twice: "' . $number . '".', $number);
        }

        $isAccepted = [] === $violations || ($this->onInvalid)($article, $violations);
        $this->numbers[$number] = $isAccepted || $isKnown;

        return $isAccepted;
    }

    /**
     * An assignment to a group goes with its article. Without this, it would name one that is not there.
     */
    public function acceptsMap(Element $map): bool
    {
        return $this->numbers[$map->textOf('ART_ID')] ?? true;
    }
}
