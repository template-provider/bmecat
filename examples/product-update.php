<?php

declare(strict_types = 1);

// One article is new, one has changed, one is gone (T_UPDATE_PRODUCTS).
//
//     php examples/product-update.php

use TemplateProvider\BMEcat\DocumentBuilder;
use TemplateProvider\BMEcat\Node\ArticlePrice;
use TemplateProvider\BMEcat\Node\ArticleToCatalogGroupMap;
use TemplateProvider\BMEcat\Node\Document;
use TemplateProvider\BMEcat\Node\Header;
use TemplateProvider\BMEcat\Node\UpdateProducts;
use TemplateProvider\BMEcat\Node\UpdateProductsArticle;
use TemplateProvider\BMEcat\NodeBuilder;
use TemplateProvider\BMEcat\Type\UpdateMode;

require_once __DIR__ . '/../vendor/autoload.php';

$update = new UpdateProducts();
$update->setPreviousVersion(0);

foreach ([
    ['SCREW-10', UpdateMode::New, 'Hexagon screw M10 x 40', 0.45],
    ['SCREW-8', UpdateMode::Update, 'Hexagon screw M8 x 40, zinc-plated', 0.38],
    ['SCREW-6', UpdateMode::Delete, 'Hexagon screw M6 x 40', 0.25],
] as [$number, $mode, $description, $price]) {
    // BMEcat wants the whole article, also if it is deleted
    $update->addArticle(NodeBuilder::fromArray([
        'id' => $number,
        'mode' => $mode,
        'detail' => ['description_short' => $description],
        'order_details' => ['order_unit' => 'C62'],
        'prices' => [NodeBuilder::fromArray(['type' => 'net_list', 'price' => $price, 'currency' => 'EUR'], new ArticlePrice())],
    ], new UpdateProductsArticle()));
}

$update->setArticleToCatalogGroups([
    NodeBuilder::fromArray(['mode' => UpdateMode::New, 'art_id' => 'SCREW-10', 'catalog_group_id' => '2'], new ArticleToCatalogGroupMap()),
    NodeBuilder::fromArray(['mode' => UpdateMode::Delete, 'art_id' => 'SCREW-6', 'catalog_group_id' => '2'], new ArticleToCatalogGroupMap()),
]);

$document = new Document();
$document->setHeader(NodeBuilder::fromArray([
    'catalog' => ['language' => 'eng', 'id' => 'SCREWS', 'version' => '1.0'],
    'supplier' => ['name' => 'Example Ltd.'],
], new Header()));
$document->setUpdateProducts($update);

echo DocumentBuilder::create()->setDocument($document)->toString();
