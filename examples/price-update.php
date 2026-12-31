<?php

declare(strict_types = 1);

// New prices for articles that the receiver already knows (T_UPDATE_PRICES).
//
//     php examples/price-update.php

use TemplateProvider\BMEcat\DocumentBuilder;
use TemplateProvider\BMEcat\Node\ArticlePrice;
use TemplateProvider\BMEcat\Node\ArticlePriceDetail;
use TemplateProvider\BMEcat\Node\Document;
use TemplateProvider\BMEcat\Node\Header;
use TemplateProvider\BMEcat\Node\UpdatePrices;
use TemplateProvider\BMEcat\Node\UpdatePricesArticle;
use TemplateProvider\BMEcat\NodeBuilder;
use TemplateProvider\BMEcat\Type\PriceType;

require_once __DIR__ . '/../vendor/autoload.php';

$article = new UpdatePricesArticle();
$article->setId('SCREW-8');

// a price that always applies, and a lower one from 100 pieces
$article->addPrice(NodeBuilder::fromArray(['type' => PriceType::NetCustomer, 'price' => 0.38, 'currency' => 'EUR'], new ArticlePrice()));
$article->addPrice(NodeBuilder::fromArray(['type' => PriceType::NetCustomer, 'price' => 0.33, 'currency' => 'EUR', 'lower_bound' => 100], new ArticlePrice()));

// a price for one month
$article->addPriceDetail(NodeBuilder::fromArray([
    'date_time_start' => ['date' => '2027-03-01'],
    'date_time_end' => ['date' => '2027-03-31'],
    'prices' => [NodeBuilder::fromArray(['type' => PriceType::NetCustomer, 'price' => 0.29, 'currency' => 'EUR'], new ArticlePrice())],
], new ArticlePriceDetail()));

$update = new UpdatePrices();
$update->setPreviousVersion(1); // the number of the update before this one, 0 right after a new catalog
$update->addArticle($article);

$document = new Document();
$document->setHeader(NodeBuilder::fromArray([
    'catalog' => ['language' => 'eng', 'id' => 'SCREWS', 'version' => '1.0'],
    'supplier' => ['name' => 'Example Ltd.'],
], new Header()));
$document->setUpdatePrices($update);

echo DocumentBuilder::create()->setDocument($document)->toString();
