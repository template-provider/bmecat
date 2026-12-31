<?php

declare(strict_types = 1);

// Shows where a catalog differs from BMEcat 1.2.
//
//     php examples/validation.php

use TemplateProvider\BMEcat\DocumentBuilder;
use TemplateProvider\BMEcat\Exception\InvalidDocumentException;
use TemplateProvider\BMEcat\Node\ArticlePrice;
use TemplateProvider\BMEcat\Node\Document;
use TemplateProvider\BMEcat\Node\Header;
use TemplateProvider\BMEcat\Node\NewCatalog;
use TemplateProvider\BMEcat\Node\NewCatalogArticle;
use TemplateProvider\BMEcat\NodeBuilder;

require_once __DIR__ . '/../vendor/autoload.php';

$catalog = new NewCatalog();
$catalog->addArticle(NodeBuilder::fromArray([
    'detail' => ['description_short' => str_repeat('A very long name. ', 5), 'ean' => '400638133393112'],
    'order_details' => ['order_unit' => 'piece'],
    'prices' => [NodeBuilder::fromArray(['type' => 'cheap', 'price' => 0.35, 'currency' => 'Euro'], new ArticlePrice())],
], new NewCatalogArticle('SCREW-8')));

$document = new Document();
$document->setHeader(NodeBuilder::fromArray([
    'catalog' => ['language' => 'en', 'id' => 'SCREWS', 'version' => '1.0'],
    'supplier' => ['name' => ''],
], new Header()));
$document->setNewCatalog($catalog);

$builder = DocumentBuilder::create()->setDocument($document);

foreach ($builder->validate() as $violation) {
    // $violation->path, $violation->message and $violation->supplierAid have the parts of it
    echo $violation, PHP_EOL;
}

// or stop at once
try {
    $builder->assertValid();
} catch (InvalidDocumentException $e) {
    echo PHP_EOL, $e->getMessage(), PHP_EOL;
}
