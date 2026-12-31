<?php

declare(strict_types = 1);

// The output of version 1.x, for a receiver that relies on its order and names.
//
//     php examples/version-1.php

use TemplateProvider\BMEcat\DocumentBuilder;
use TemplateProvider\BMEcat\Node\ArticlePrice;
use TemplateProvider\BMEcat\Node\Document;
use TemplateProvider\BMEcat\Node\Header;
use TemplateProvider\BMEcat\Node\NewCatalog;
use TemplateProvider\BMEcat\Node\NewCatalogArticle;
use TemplateProvider\BMEcat\NodeBuilder;
use TemplateProvider\BMEcat\OutputFormat;

require_once __DIR__ . '/../vendor/autoload.php';

$catalog = new NewCatalog();
$catalog->addArticle(NodeBuilder::fromArray([
    'detail' => ['description_short' => 'Hexagon screw M8 x 40', 'ean' => '', 'delivery_time' => 4],
    'order_details' => ['order_unit' => 'C62'],
    'prices' => [NodeBuilder::fromArray(['type' => 'net_list', 'price' => 1, 'currency' => 'EUR'], new ArticlePrice())],
], new NewCatalogArticle('SCREW-8')));

$document = new Document();
$document->setHeader(NodeBuilder::fromArray([
    'catalog' => ['language' => 'eng', 'id' => 'SCREWS', 'version' => '1.0'],
    'supplier' => ['name' => 'Example Ltd.'],
], new Header()));
$document->setNewCatalog($catalog);

echo DocumentBuilder::create()
    ->setFormat(OutputFormat::Version1)
    ->setDocument($document)
    ->toString();
