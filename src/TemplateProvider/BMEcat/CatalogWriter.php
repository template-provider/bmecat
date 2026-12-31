<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat;

use Closure;
use TemplateProvider\BMEcat\Exception\WriteException;
use TemplateProvider\BMEcat\Node\ArticleToCatalogGroupMap;
use TemplateProvider\BMEcat\Node\Document;
use TemplateProvider\BMEcat\Node\NewCatalogArticle;
use TemplateProvider\BMEcat\Node\UpdatePricesArticle;
use TemplateProvider\BMEcat\Node\UpdateProductsArticle;
use TemplateProvider\BMEcat\Validation\Violation;
use TemplateProvider\BMEcat\Xml\TargetFile;
use Throwable;

/**
 * Writes a catalog article by article. With $onInvalidArticle, only their numbers stay in memory.
 *
 * The result is the same as that of DocumentBuilder::toString().
 */
final readonly class CatalogWriter
{
    public function __construct(private DocumentBuilder $builder) {}

    /**
     * The file appears when it is complete. If anything fails, an existing file stays as it is.
     *
     * @param string $file a local path, because the file is renamed at the end; an existing file keeps its permissions, and a link still points to it
     * @param Document $document with the header and everything that does not come from the other arguments
     * @param iterable<NewCatalogArticle|UpdatePricesArticle|UpdateProductsArticle> $articles
     * @param iterable<ArticleToCatalogGroupMap> $groupMaps read after the articles, so they can be collected on the way
     * @param null|Closure(NewCatalogArticle|UpdatePricesArticle|UpdateProductsArticle, non-empty-list<Violation>): bool $onInvalidArticle decides whether an article that differs from the standard is written; without it, articles are not validated
     *
     * @throws WriteException
     */
    public function write(string $file, Document $document, iterable $articles, iterable $groupMaps = [], ?Closure $onInvalidArticle = null): void
    {
        $transaction = $document->getTransaction() ?? throw new WriteException('The document has no transaction, such as setNewCatalog().');
        $target = new TargetFile($file);

        try {
            foreach ((new CatalogStream($this->builder->getFormat()))->pieces($document, $transaction, $articles, $groupMaps, $onInvalidArticle) as $piece) {
                $target->write($piece);
            }

            $target->commit();
        } catch (Throwable $e) {
            $target->discard();

            throw $e;
        }
    }
}
