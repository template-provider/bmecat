<?php

declare(strict_types = 1);

// A catalog of any size, written article by article. Every tenth article has a mistake and is left out.
//
//     php examples/large-catalog.php catalog.xml 50000

use TemplateProvider\BMEcat\CatalogWriter;
use TemplateProvider\BMEcat\DocumentBuilder;
use TemplateProvider\BMEcat\Node\ArticlePrice;
use TemplateProvider\BMEcat\Node\ArticleToCatalogGroupMap;
use TemplateProvider\BMEcat\Node\CatalogGroupSystem;
use TemplateProvider\BMEcat\Node\CatalogStructure;
use TemplateProvider\BMEcat\Node\Document;
use TemplateProvider\BMEcat\Node\Header;
use TemplateProvider\BMEcat\Node\NewCatalog;
use TemplateProvider\BMEcat\Node\NewCatalogArticle;
use TemplateProvider\BMEcat\Node\UpdatePricesArticle;
use TemplateProvider\BMEcat\Node\UpdateProductsArticle;
use TemplateProvider\BMEcat\NodeBuilder;
use TemplateProvider\BMEcat\Type\GroupType;

require_once __DIR__ . '/../vendor/autoload.php';

$file = $argv[1] ?? 'catalog.xml';
$count = (int) ($argv[2] ?? 1000);

$catalog = new NewCatalog();
$catalog->setCatalogGroupSystems([NodeBuilder::fromArray(['catalog_structures' => [
    NodeBuilder::fromArray(['type' => GroupType::Root, 'group_id' => '1', 'group_name' => 'Catalog', 'parent_id' => '0'], new CatalogStructure()),
    NodeBuilder::fromArray(['type' => GroupType::Leaf, 'group_id' => '2', 'group_name' => 'Screws', 'parent_id' => '1'], new CatalogStructure()),
]], new CatalogGroupSystem())]);

$document = new Document();
$document->setNewCatalog($catalog);
$document->setHeader(NodeBuilder::fromArray([
    'catalog' => ['language' => 'eng', 'id' => 'SCREWS', 'version' => '1.0'],
    'supplier' => ['name' => 'Example Ltd.'],
], new Header()));

// Read the articles from your database here, some hundred at a time. Only one node is in memory.
$articles = static function (int $count): Generator {
    for ($number = 1; $number <= $count; ++$number) {
        yield NodeBuilder::fromArray([
            'detail' => ['description_short' => 0 === $number % 10 ? '' : 'Screw number ' . $number],
            'order_details' => ['order_unit' => 'C62'],
            'prices' => [NodeBuilder::fromArray(['type' => 'net_list', 'price' => $number / 100, 'currency' => 'EUR'], new ArticlePrice())],
        ], new NewCatalogArticle('SCREW-' . $number));
    }
};

// Every article belongs into the group "Screws". An assignment of an article that was left out is left out as well.
$groupMaps = static function (int $count): Generator {
    for ($number = 1; $number <= $count; ++$number) {
        yield NodeBuilder::fromArray(['art_id' => 'SCREW-' . $number, 'catalog_group_id' => '2'], new ArticleToCatalogGroupMap());
    }
};

(new CatalogWriter(DocumentBuilder::create()))->write(
    $file,
    $document,
    $articles($count),
    $groupMaps($count),
    static function (NewCatalogArticle|UpdatePricesArticle|UpdateProductsArticle $article, array $violations): bool {
        echo 'Left out: ', implode(' ', $violations), PHP_EOL;

        return false;
    },
);
