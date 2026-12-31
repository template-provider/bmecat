<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat;

use Closure;
use TemplateProvider\BMEcat\Node\ArticleToCatalogGroupMap;
use TemplateProvider\BMEcat\Node\Document;
use TemplateProvider\BMEcat\Node\NewCatalog;
use TemplateProvider\BMEcat\Node\NewCatalogArticle;
use TemplateProvider\BMEcat\Node\NodeInterface;
use TemplateProvider\BMEcat\Node\UpdatePrices;
use TemplateProvider\BMEcat\Node\UpdatePricesArticle;
use TemplateProvider\BMEcat\Node\UpdateProducts;
use TemplateProvider\BMEcat\Node\UpdateProductsArticle;
use TemplateProvider\BMEcat\Validation\ArticleFilter;
use TemplateProvider\BMEcat\Validation\Violation;
use TemplateProvider\BMEcat\Xml\Element;
use TemplateProvider\BMEcat\Xml\ElementWriter;
use TemplateProvider\BMEcat\Xml\Renderer;

/**
 * The XML of a document in pieces, with one article at a time in memory. DocumentBuilder and CatalogWriter both use it.
 *
 * @internal
 */
final readonly class CatalogStream
{
    private Renderer $renderer;

    public function __construct(private OutputFormat $format)
    {
        $this->renderer = new Renderer($format);
    }

    /**
     * @param NewCatalog|UpdatePrices|UpdateProducts $transaction that of the document
     * @param iterable<NewCatalogArticle|UpdatePricesArticle|UpdateProductsArticle> $articles more of them than the document has
     * @param iterable<ArticleToCatalogGroupMap> $groupMaps more of them than the document has
     * @param null|Closure(NewCatalogArticle|UpdatePricesArticle|UpdateProductsArticle, non-empty-list<Violation>): bool $onInvalidArticle
     *
     * @return iterable<string>
     */
    public function pieces(Document $document, NewCatalog|UpdatePrices|UpdateProducts $transaction, iterable $articles = [], iterable $groupMaps = [], ?Closure $onInvalidArticle = null): iterable
    {
        $root = $this->renderer->render($this->withoutLists($document, $transaction));
        $children = $root->children();
        $frame = array_pop($children);
        \assert($frame instanceof Element);

        $writer = new ElementWriter();
        $writer->open($root);

        foreach ($children as $child) {
            $writer->write($child);
        }

        $writer->open($frame);
        $filter = new ArticleFilter($frame->name, $onInvalidArticle);

        foreach ($this->elements($frame, $transaction, $articles, $groupMaps, $filter) as $element) {
            $writer->write($element);

            yield $writer->take();
        }

        $writer->close();
        $writer->close();
        $writer->finish();

        yield $writer->take();
    }

    /**
     * Articles and assignments are rendered one by one later on.
     */
    private function withoutLists(Document $document, NewCatalog|UpdatePrices|UpdateProducts $transaction): Document
    {
        $transaction = clone $transaction;
        $transaction->setArticles(null);

        if (!$transaction instanceof UpdatePrices) {
            $transaction->setArticleToCatalogGroups(null);
        }

        $document = clone $document;

        match (true) {
            $transaction instanceof NewCatalog => $document->setNewCatalog($transaction),
            $transaction instanceof UpdateProducts => $document->setUpdateProducts($transaction),
            $transaction instanceof UpdatePrices => $document->setUpdatePrices($transaction),
        };

        return $document;
    }

    /**
     * Everything in the transaction, in the right order.
     *
     * @param iterable<NewCatalogArticle|UpdatePricesArticle|UpdateProductsArticle> $articles
     * @param iterable<ArticleToCatalogGroupMap> $groupMaps
     *
     * @return iterable<Element>
     */
    private function elements(Element $frame, NewCatalog|UpdatePrices|UpdateProducts $transaction, iterable $articles, iterable $groupMaps, ArticleFilter $filter): iterable
    {
        // version 1.x put the groups behind the articles
        $isBehind = fn (Element $element): bool => OutputFormat::Version1 === $this->format && 'CATALOG_GROUP_SYSTEM' === $element->name;

        yield from array_filter($frame->children(), static fn (Element $element): bool => !$isBehind($element));

        foreach ($this->each($transaction->getArticles(), $frame->name) as $element) {
            $filter->add($element);

            yield $element;
        }

        yield from $this->accepted($articles, $frame->name, $filter);

        yield from array_filter($frame->children(), $isBehind);

        yield from $this->each($transaction instanceof UpdatePrices ? [] : $transaction->getArticleToCatalogGroups(), $frame->name);

        foreach ($this->each($groupMaps, $frame->name) as $element) {
            if ($filter->acceptsMap($element)) {
                yield $element;
            }
        }
    }

    /**
     * @param iterable<NewCatalogArticle|UpdatePricesArticle|UpdateProductsArticle> $articles
     *
     * @return iterable<Element>
     */
    private function accepted(iterable $articles, string $parent, ArticleFilter $filter): iterable
    {
        foreach ($articles as $article) {
            $element = $this->renderer->render($article, $parent);

            if ($filter->accepts($article, $element)) {
                yield $element;
            }
        }
    }

    /**
     * @param null|iterable<NodeInterface> $nodes
     *
     * @return iterable<Element>
     */
    private function each(?iterable $nodes, string $parent): iterable
    {
        foreach ($nodes ?? [] as $node) {
            yield $this->renderer->render($node, $parent);
        }
    }
}
