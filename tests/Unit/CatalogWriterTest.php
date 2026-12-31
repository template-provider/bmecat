<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Tests\Unit;

use Generator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use RuntimeException;
use TemplateProvider\BMEcat\CatalogWriter;
use TemplateProvider\BMEcat\DocumentBuilder;
use TemplateProvider\BMEcat\Exception\WriteException;
use TemplateProvider\BMEcat\Node\ArticleDetails;
use TemplateProvider\BMEcat\Node\ArticleToCatalogGroupMap;
use TemplateProvider\BMEcat\Node\Document;
use TemplateProvider\BMEcat\Node\Header;
use TemplateProvider\BMEcat\Node\NewCatalog;
use TemplateProvider\BMEcat\Node\NewCatalogArticle;
use TemplateProvider\BMEcat\Node\NodeInterface;
use TemplateProvider\BMEcat\Node\UpdatePricesArticle;
use TemplateProvider\BMEcat\OutputFormat;
use TemplateProvider\BMEcat\Tests\Characterisation\Catalogs;
use TemplateProvider\BMEcat\Tests\Documents;
use TemplateProvider\BMEcat\Validation\Violation;

final class CatalogWriterTest extends TestCase
{
    private string $directory;

    private string $file;

    protected function setUp(): void
    {
        $this->directory = sys_get_temp_dir() . '/bmecat-' . bin2hex(random_bytes(6));
        mkdir($this->directory);
        $this->file = $this->directory . '/catalog.xml';
    }

    protected function tearDown(): void
    {
        foreach (scandir($this->directory) as $file) {
            if (!is_dir($this->directory . '/' . $file)) {
                unlink($this->directory . '/' . $file);
            }
        }

        rmdir($this->directory);
    }

    #[DataProvider('formats')]
    public function test_it_writes_the_same_as_the_builder(OutputFormat $format): void
    {
        $builder = DocumentBuilder::create()->setFormat($format);

        foreach ([Catalogs::shop(), Documents::newCatalog()] as $document) {
            $expected = $builder->setDocument($document)->toString();
            $catalog = $document->getNewCatalog();
            [$articles, $maps] = [$catalog->getArticles() ?? [], $catalog->getArticleToCatalogGroups() ?? []];
            $catalog->setArticles(null);
            $catalog->setArticleToCatalogGroups(null);

            (new CatalogWriter($builder))->write($this->file, $document, $articles, $maps);
            self::assertStringEqualsFile($this->file, $expected);
        }
    }

    /**
     * @return iterable<string, array{OutputFormat}>
     */
    public static function formats(): iterable
    {
        yield 'standard' => [OutputFormat::Standard];

        yield 'version 1' => [OutputFormat::Version1];
    }

    public function test_what_the_document_contains_already_comes_first(): void
    {
        $document = Catalogs::shop();
        $expected = DocumentBuilder::create()->setDocument($document)->toString();
        $catalog = $document->getNewCatalog();
        [$first, $second] = $catalog->getArticles() ?? [];
        $maps = $catalog->getArticleToCatalogGroups() ?? [];
        $catalog->setArticles([$first]);
        $catalog->setArticleToCatalogGroups(\array_slice($maps, 0, 1));

        (new CatalogWriter(new DocumentBuilder()))->write($this->file, $document, [$second], \array_slice($maps, 1));
        self::assertStringEqualsFile($this->file, $expected);
    }

    public function test_it_writes_updates(): void
    {
        foreach (['update-products' => Documents::updateProducts(), 'update-prices' => Documents::updatePrices()] as $file => $document) {
            $update = 'update-prices' === $file ? $document->getUpdatePrices() : $document->getUpdateProducts();
            $articles = $update->getArticles() ?? [];
            $update->setArticles(null);

            (new CatalogWriter(new DocumentBuilder()))->write($this->file, $document, $articles, [], static fn (): bool => false);
            self::assertFileEquals(__DIR__ . '/../Fixtures/Standard/' . $file . '.xml', $this->file);
        }
    }

    public function test_assignments_can_be_collected_while_the_articles_are_written(): void
    {
        $collected = [];
        $articles = static function () use (&$collected): Generator {
            foreach (['1', '2'] as $id) {
                $collected[] = self::map($id);

                yield new NewCatalogArticle($id);
            }
        };
        $maps = static function () use (&$collected): Generator {
            yield from $collected;
        };

        (new CatalogWriter(new DocumentBuilder()))->write($this->file, self::emptyCatalog(), $articles(), $maps());
        $xml = (string) file_get_contents($this->file);

        self::assertSame(2, substr_count($xml, '<ARTICLE>'));
        self::assertSame(2, substr_count($xml, '<ARTICLE_TO_CATALOGGROUP_MAP>'));
    }

    #[DataProvider('formats')]
    public function test_the_caller_decides_about_invalid_articles(OutputFormat $format): void
    {
        $catalog = Documents::newCatalog()->getNewCatalog();
        $emptyEan = new NewCatalogArticle('BAD');
        $emptyEan->setDetail(Documents::node(ArticleDetails::class, ['ean' => '']));
        $articles = [...$catalog->getArticles() ?? [], $emptyEan, new NewCatalogArticle('TOLERATED')];
        $maps = array_map(self::map(...), ['BAD', 'TOLERATED', 'SCREW-8']);
        $seen = [];

        (new CatalogWriter(DocumentBuilder::create()->setFormat($format)))->write($this->file, self::emptyCatalog(), $articles, $maps, static function (NodeInterface $article, array $violations) use (&$seen): bool {
            self::assertInstanceOf(NewCatalogArticle::class, $article);
            self::assertContainsOnlyInstancesOf(Violation::class, $violations);
            $seen[$article->getId()] = \count($violations);

            return 'BAD' !== $article->getId();
        });
        $xml = (string) file_get_contents($this->file);

        self::assertSame(['BAD' => 3, 'TOLERATED' => 3], $seen);
        self::assertStringNotContainsString('BAD', $xml);
        self::assertStringContainsString('<SUPPLIER_AID><![CDATA[TOLERATED]]>', $xml);
        self::assertStringContainsString('<ART_ID><![CDATA[TOLERATED]]>', $xml);
        self::assertStringContainsString('<ART_ID><![CDATA[SCREW-8]]>', $xml);
    }

    public function test_an_error_keeps_the_old_file(): void
    {
        file_put_contents($this->file, 'yesterday');
        $articles = static function (): Generator {
            yield new NewCatalogArticle('1');

            throw new RuntimeException('The database is gone.');
        };

        try {
            (new CatalogWriter(new DocumentBuilder()))->write($this->file, self::emptyCatalog(), $articles());
            self::fail('No exception.');
        } catch (RuntimeException $e) {
            self::assertSame('The database is gone.', $e->getMessage());
        }

        self::assertStringEqualsFile($this->file, 'yesterday');
        self::assertSame([$this->file], glob($this->directory . '/*'));
    }

    public function test_a_file_keeps_its_permissions(): void
    {
        file_put_contents($this->file, 'yesterday');
        chmod($this->file, 0o640);
        (new CatalogWriter(new DocumentBuilder()))->write($this->file, self::emptyCatalog(), []);
        clearstatcache();

        self::assertSame(0o640, (int) fileperms($this->file) & 0o7777);
        self::assertStringNotEqualsFile($this->file, 'yesterday');
    }

    public function test_nobody_else_can_read_the_file_while_it_is_written(): void
    {
        file_put_contents($this->file, 'old');
        chmod($this->file, 0o600);
        $articles = (function (): Generator {
            $files = glob($this->file . '.*.tmp');
            self::assertIsArray($files);
            self::assertCount(1, $files);
            self::assertSame(0o600, (int) fileperms($files[0]) & 0o777);

            yield new NewCatalogArticle('1');
        })();

        (new CatalogWriter(new DocumentBuilder()))->write($this->file, self::emptyCatalog(), $articles);

        self::assertStringNotEqualsFile($this->file, 'old');
    }

    public function test_a_link_stays_a_link(): void
    {
        mkdir($this->directory . '/target');
        $target = $this->directory . '/target/catalog.xml';
        file_put_contents($target, 'yesterday');
        symlink('target/catalog.xml', $this->file);

        try {
            (new CatalogWriter(new DocumentBuilder()))->write($this->file, self::emptyCatalog(), []);

            self::assertTrue(is_link($this->file));
            self::assertStringNotEqualsFile($target, 'yesterday');
        } finally {
            unlink($target);
            rmdir($this->directory . '/target');
        }
    }

    public function test_a_link_to_nothing(): void
    {
        symlink('missing/catalog.xml', $this->file);

        $this->expectException(WriteException::class);
        $this->expectExceptionMessage('The link ' . $this->file . ' points to nothing.');
        (new CatalogWriter(new DocumentBuilder()))->write($this->file, self::emptyCatalog(), []);
    }

    public function test_an_empty_catalog_is_the_same_as_that_of_the_builder(): void
    {
        foreach (OutputFormat::cases() as $format) {
            $builder = DocumentBuilder::create()->setFormat($format)->setDocument(self::emptyCatalog());
            (new CatalogWriter($builder))->write($this->file, self::emptyCatalog(), []);

            self::assertStringEqualsFile($this->file, $builder->toString());
            self::assertStringContainsString('  <T_NEW_CATALOG/>', $builder->toString());
        }
    }

    public function test_numbers_that_are_used_twice(): void
    {
        [$valid] = Documents::newCatalog()->getNewCatalog()->getArticles() ?? [];
        $document = self::emptyCatalog();
        $document->getNewCatalog()->setArticles([new NewCatalogArticle('FIRST')]);
        $seen = [];
        $articles = [new NewCatalogArticle('SCREW-8'), $valid, new NewCatalogArticle('SCREW-8'), $valid, new NewCatalogArticle('FIRST')];

        (new CatalogWriter(new DocumentBuilder()))->write($this->file, $document, $articles, [self::map('SCREW-8'), self::map('FIRST')], static function (NodeInterface $article, array $violations) use (&$seen): bool {
            $seen[] = array_map(strval(...), $violations);

            return false;
        });
        $xml = (string) file_get_contents($this->file);

        self::assertSame([3, 4, 1, 4], array_map(\count(...), $seen));
        self::assertSame(['Article "SCREW-8": ARTICLE/SUPPLIER_AID is used twice: "SCREW-8".'], $seen[2]);
        self::assertSame(2, substr_count($xml, '<ARTICLE>'));
        self::assertStringContainsString('<ART_ID><![CDATA[SCREW-8]]>', $xml);
        self::assertStringContainsString('<ART_ID><![CDATA[FIRST]]>', $xml);
    }

    public function test_an_update_may_name_an_article_twice(): void
    {
        $document = Documents::updatePrices();
        $articles = $document->getUpdatePrices()->getArticles() ?? [];

        $this->expectNotToPerformAssertions();
        (new CatalogWriter(new DocumentBuilder()))->write($this->file, $document, $articles, [], static fn (): never => throw new RuntimeException('It is valid.'));
    }

    public function test_an_article_without_a_number(): void
    {
        $document = Documents::updatePrices();
        $seen = [];
        (new CatalogWriter(new DocumentBuilder()))->write($this->file, $document, [new UpdatePricesArticle()], [], static function (NodeInterface $article, array $violations) use (&$seen): bool {
            $seen = $violations;

            return false;
        });

        self::assertSame(['Article "": ARTICLE/SUPPLIER_AID is missing.', 'Article "": ARTICLE/ARTICLE_PRICE_DETAILS is missing.'], array_map(strval(...), $seen));
    }

    public function test_a_full_disk_keeps_the_old_file(): void
    {
        stream_wrapper_register('fulldisk', FullDisk::class);

        try {
            (new CatalogWriter(new DocumentBuilder()))->write('fulldisk://catalog.xml', self::emptyCatalog(), []);
            self::fail('No exception.');
        } catch (WriteException $e) {
            self::assertSame('Cannot write the catalog, the disk may be full.', $e->getMessage());
            self::assertSame(['unlink'], FullDisk::$calls);
        } finally {
            stream_wrapper_unregister('fulldisk');
        }
    }

    public function test_a_document_needs_a_transaction(): void
    {
        $document = new Document();
        $document->setHeader(new Header());

        $this->expectException(WriteException::class);
        $this->expectExceptionMessage('The document has no transaction, such as setNewCatalog().');
        (new CatalogWriter(new DocumentBuilder()))->write($this->file, $document, []);
    }

    public function test_a_directory_that_does_not_exist(): void
    {
        $this->expectException(WriteException::class);
        $this->expectExceptionMessage('Cannot write to ' . $this->directory . '/missing/catalog.xml.');
        (new CatalogWriter(new DocumentBuilder()))->write($this->directory . '/missing/catalog.xml', self::emptyCatalog(), []);
    }

    public function test_a_target_that_is_a_directory(): void
    {
        try {
            (new CatalogWriter(new DocumentBuilder()))->write($this->directory . '/', self::emptyCatalog(), []);
            self::fail('No exception.');
        } catch (WriteException $e) {
            self::assertSame('Cannot write to ' . $this->directory . '/.', $e->getMessage());
            self::assertSame([], glob($this->directory . '/{,.}*.tmp', GLOB_BRACE));
        }
    }

    private static function emptyCatalog(): Document
    {
        $document = new Document();
        $document->setHeader(new Header());
        $document->setNewCatalog(new NewCatalog());

        return $document;
    }

    private static function map(string $article): ArticleToCatalogGroupMap
    {
        $map = new ArticleToCatalogGroupMap();
        $map->setArtId($article);
        $map->setCatalogGroupId('1');

        return $map;
    }
}
