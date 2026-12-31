<?php

declare(strict_types = 1);

// A complete catalog with one article, written into one string.
//
//     php examples/small-catalog.php

use TemplateProvider\BMEcat\DocumentBuilder;
use TemplateProvider\BMEcat\Node\ArticleFeature;
use TemplateProvider\BMEcat\Node\ArticleFeatures;
use TemplateProvider\BMEcat\Node\ArticlePrice;
use TemplateProvider\BMEcat\Node\ArticleToCatalogGroupMap;
use TemplateProvider\BMEcat\Node\CatalogGroupSystem;
use TemplateProvider\BMEcat\Node\CatalogStructure;
use TemplateProvider\BMEcat\Node\Document;
use TemplateProvider\BMEcat\Node\FeatureValue;
use TemplateProvider\BMEcat\Node\Header;
use TemplateProvider\BMEcat\Node\Keyword;
use TemplateProvider\BMEcat\Node\Mime;
use TemplateProvider\BMEcat\Node\NewCatalog;
use TemplateProvider\BMEcat\Node\NewCatalogArticle;
use TemplateProvider\BMEcat\NodeBuilder;
use TemplateProvider\BMEcat\Type\GroupType;
use TemplateProvider\BMEcat\Type\MimePurpose;
use TemplateProvider\BMEcat\Type\PriceType;

require_once __DIR__ . '/../vendor/autoload.php';

// Who sells what to whom. Keys are the names of the setters, a nested array becomes the node that the setter wants.
$header = NodeBuilder::fromArray([
    'generator_info' => 'Example shop',
    'catalog' => [
        'language' => 'eng',
        'id' => 'SCREWS',
        'version' => '1.0',
        'name' => 'Screws and more',
        'date_time' => ['date' => '2027-01-15', 'time' => '06:00:00', 'timezone' => '+01:00'],
        'currency' => 'EUR',
        'mime_root' => 'https://supplier.example/media/',
    ],
    'buyer' => ['name' => 'Buyer Inc.'],
    'supplier' => ['name' => 'Example Ltd.', 'address' => ['city' => 'Example City', 'email' => 'sales@supplier.example']],
], new Header());

// The groups of the catalog, from the root to the leaves.
$groups = NodeBuilder::fromArray([
    'group_system_id' => 'SHOP',
    'catalog_structures' => [
        NodeBuilder::fromArray(['type' => GroupType::Root, 'group_id' => '1', 'group_name' => 'Catalog', 'parent_id' => '0'], new CatalogStructure()),
        NodeBuilder::fromArray(['type' => GroupType::Leaf, 'group_id' => '2', 'group_name' => 'Screws', 'parent_id' => '1'], new CatalogStructure()),
    ],
], new CatalogGroupSystem());

// Nodes have setters as well, if you like them better than arrays.
$keyword = new Keyword();
$keyword->setValue('hexagon screw');

$steel = new FeatureValue();
$steel->setValue('Steel');

$material = new ArticleFeature();
$material->setName('Material');
$material->setValue([$steel]);

$features = new ArticleFeatures();
$features->addFeature($material);

$price = new ArticlePrice();
$price->setType(PriceType::NetCustomer);
$price->setPrice(0.35);
$price->setCurrency('EUR');
$price->setTax(0.19);

$article = NodeBuilder::fromArray([
    'detail' => [
        'description_short' => 'Hexagon screw M8 x 40',
        'description_long' => '<p>Strong & stainless.</p>',
        'ean' => '4006381333931',
        'delivery_time' => 4,
        'keywords' => [$keyword],
    ],
    'features' => [$features],
    'order_details' => ['order_unit' => 'C62', 'quantity_min' => 10, 'quantity_interval' => 10],
    'prices' => [$price],
    'mimes' => [NodeBuilder::fromArray(['type' => 'image/jpeg', 'source' => 'screw-8.jpg', 'purpose' => MimePurpose::Normal], new Mime())],
], new NewCatalogArticle('SCREW-8'));

$catalog = new NewCatalog();
$catalog->setCatalogGroupSystems([$groups]);
$catalog->addArticle($article);
$catalog->setArticleToCatalogGroups([
    NodeBuilder::fromArray(['art_id' => 'SCREW-8', 'catalog_group_id' => '2'], new ArticleToCatalogGroupMap()),
]);

$document = new Document();
$document->setHeader($header);
$document->setNewCatalog($catalog);

echo DocumentBuilder::create()->setDocument($document)->toString();
