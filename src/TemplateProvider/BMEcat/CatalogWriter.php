<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat;

use Closure;
use DOMComment;
use DOMDocument;
use DOMElement;
use TemplateProvider\BMEcat\Exception\WriteException;
use TemplateProvider\BMEcat\Node\ArticleToCatalogGroupMap;
use TemplateProvider\BMEcat\Node\Document;
use TemplateProvider\BMEcat\Node\NewCatalogArticle;
use TemplateProvider\BMEcat\Node\NodeInterface;
use TemplateProvider\BMEcat\Node\UpdatePricesArticle;
use TemplateProvider\BMEcat\Node\UpdateProductsArticle;
use TemplateProvider\BMEcat\Validation\Validator;
use TemplateProvider\BMEcat\Validation\Violation;
use Throwable;

/**
 * Writes a catalog article by article, so that the memory it needs does not depend on the number of articles.
 *
 * The result is the same as that of DocumentBuilder::toString().
 */
final readonly class CatalogWriter
{
    /** The lines around an element in the place where articles are, see write() */
    private const string BEFORE = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<a>\n  <b>\n";

    private const string AFTER = "  </b>\n</a>\n";

    public function __construct(private DocumentBuilder $builder) {}

    /**
     * The file appears when it is complete. If anything fails, an existing file stays as it is.
     *
     * @param string $file a local path, because the file is renamed at the end
     * @param Document $document with the header and everything that does not come from the other arguments
     * @param iterable<NewCatalogArticle|UpdatePricesArticle|UpdateProductsArticle> $articles
     * @param iterable<ArticleToCatalogGroupMap> $groupMaps read after the articles, so they can be collected on the way
     * @param null|Closure(NewCatalogArticle|UpdatePricesArticle|UpdateProductsArticle, non-empty-list<Violation>): bool $onInvalidArticle decides whether an article that differs from the standard is written; without it, articles are not validated
     *
     * @throws WriteException
     */
    public function write(string $file, Document $document, iterable $articles, iterable $groupMaps = [], ?Closure $onInvalidArticle = null): void
    {
        $temporary = $file . '.' . bin2hex(random_bytes(4)) . '.tmp';
        $stream = @fopen($temporary, 'x');

        if (false === $stream) {
            throw new WriteException('Cannot write to ' . $temporary . '.');
        }

        try {
            $this->writeTo($stream, $document, $articles, $groupMaps, $onInvalidArticle);
        } catch (Throwable $e) {
            fclose($stream);
            unlink($temporary);

            throw $e;
        }

        if (!fclose($stream) || !@rename($temporary, $file)) {
            unlink($temporary);

            throw new WriteException('Cannot write to ' . $file . '.');
        }
    }

    /**
     * @param resource $stream
     * @param iterable<NewCatalogArticle|UpdatePricesArticle|UpdateProductsArticle> $articles
     * @param iterable<ArticleToCatalogGroupMap> $groupMaps
     * @param null|Closure(NewCatalogArticle|UpdatePricesArticle|UpdateProductsArticle, non-empty-list<Violation>): bool $onInvalidArticle
     */
    private function writeTo($stream, Document $document, iterable $articles, iterable $groupMaps, ?Closure $onInvalidArticle): void
    {
        [$transaction, $start, $middle, $end] = $this->frame($document);
        $this->put($stream, $start);
        $leftOut = [];

        foreach ($articles as $article) {
            $element = $this->render($article, $transaction);

            if ($onInvalidArticle instanceof Closure && !$this->accept($article, $transaction, $element, $onInvalidArticle)) {
                $leftOut[$article->getId()] = true;

                continue;
            }

            $this->put($stream, $this->indent($element));
        }

        $this->put($stream, $middle);

        foreach ($groupMaps as $map) {
            if (!isset($leftOut[$map->getArtId()])) {
                $this->put($stream, $this->indent($this->render($map, $transaction)));
            }
        }

        $this->put($stream, $end);
    }

    /**
     * The document without the articles: up to them, from there to the assignments, and the rest.
     *
     * @return array{string, string, string, string} with the name of the transaction first
     */
    private function frame(Document $document): array
    {
        $root = $this->builder->getRenderer()->render($document, $this->builder->getContext(), $this->builder->getFormat());
        $transaction = $root->lastElementChild;

        if (!$transaction instanceof DOMElement || !str_starts_with($transaction->tagName, 'T_')) {
            throw new WriteException('The document has no transaction, such as setNewCatalog().');
        }

        $mark = 'articles ' . bin2hex(random_bytes(16));
        $next = $transaction->firstElementChild;
        // version 1.x put the groups behind the articles
        $behind = OutputFormat::Version1 === $this->builder->getFormat() ? ['CATALOG_GROUP_SYSTEM', 'ARTICLE_TO_CATALOGGROUP_MAP'] : ['ARTICLE_TO_CATALOGGROUP_MAP'];

        while ($next instanceof DOMElement && !\in_array($next->tagName, $behind, true)) {
            $next = $next->nextElementSibling;
        }

        $transaction->insertBefore($this->comment($root, $mark), $next);
        $transaction->append($this->comment($root, $mark));
        $parts = explode('    <!--' . $mark . "-->\n", (string) $root->ownerDocument?->saveXML());
        \assert(3 === \count($parts));

        return [$transaction->tagName, ...$parts];
    }

    private function comment(DOMElement $root, string $text): DOMComment
    {
        return $root->ownerDocument?->createComment($text) ?? throw new WriteException('The document is gone.');
    }

    private function render(NodeInterface $node, string $transaction): DOMElement
    {
        return $this->builder->getRenderer()->render($node, $this->builder->getContext(), $this->builder->getFormat(), $transaction);
    }

    /**
     * @param Closure(NewCatalogArticle|UpdatePricesArticle|UpdateProductsArticle, non-empty-list<Violation>): bool $onInvalidArticle
     */
    private function accept(NewCatalogArticle|UpdatePricesArticle|UpdateProductsArticle $article, string $transaction, DOMElement $element, Closure $onInvalidArticle): bool
    {
        if (OutputFormat::Standard !== $this->builder->getFormat()) {
            $element = $this->builder->getRenderer()->render($article, $this->builder->getContext(), OutputFormat::Standard, $transaction);
        }

        $violations = (new Validator())->validate($element, $transaction);

        return [] === $violations || $onInvalidArticle($article, $violations);
    }

    /**
     * Lets libxml indent the element as deep as it will be in the catalog.
     */
    private function indent(DOMElement $element): string
    {
        $document = $element->ownerDocument;
        \assert($document instanceof DOMDocument);
        $outer = $document->createElement('a');
        $inner = $outer->appendChild($document->createElement('b'));
        $element->replaceWith($outer);
        $inner->appendChild($element);

        return substr((string) $document->saveXML(), \strlen(self::BEFORE), -\strlen(self::AFTER));
    }

    /**
     * @param resource $stream
     */
    private function put($stream, string $text): void
    {
        if (\strlen($text) !== @fwrite($stream, $text)) {
            throw new WriteException('Cannot write the catalog, the disk may be full.');
        }
    }
}
