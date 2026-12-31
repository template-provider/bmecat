<?php

declare(strict_types = 1);

// Time and memory for an invented catalog. Not a check: the numbers depend on the machine.
//
// Needs /proc, so Linux.
//
//     php tools/benchmark.php 5000 string|writer|validate [path to vendor/autoload.php of another version]

use TemplateProvider\BMEcat\CatalogWriter;
use TemplateProvider\BMEcat\DocumentBuilder;
use TemplateProvider\BMEcat\Node\ArticleDetails;
use TemplateProvider\BMEcat\Node\ArticleFeature;
use TemplateProvider\BMEcat\Node\ArticleFeatures;
use TemplateProvider\BMEcat\Node\ArticleOrderDetails;
use TemplateProvider\BMEcat\Node\ArticlePrice;
use TemplateProvider\BMEcat\Node\Catalog;
use TemplateProvider\BMEcat\Node\Document;
use TemplateProvider\BMEcat\Node\FeatureValue;
use TemplateProvider\BMEcat\Node\Header;
use TemplateProvider\BMEcat\Node\Keyword;
use TemplateProvider\BMEcat\Node\Mime;
use TemplateProvider\BMEcat\Node\NewCatalog;
use TemplateProvider\BMEcat\Node\NewCatalogArticle;
use TemplateProvider\BMEcat\Node\Supplier;

$count = (int) ($argv[1] ?? 5000);
$mode = $argv[2] ?? 'writer';

require_once $argv[3] ?? __DIR__ . '/../vendor/autoload.php';

$article = static function (int $number): NewCatalogArticle {
    $details = new ArticleDetails();
    $details->setDescriptionShort('Hexagon screw number ' . $number);
    $details->setDescriptionLong(str_repeat('<p>Strong & stainless, for wood and metal. Größe M8 × 40.</p>' . "\n", 40));
    $details->setEan('4006381333931');
    $details->setDeliveryTime(4);
    $details->setManufacturerName('Example Works');

    foreach (['screw', 'hexagon', 'steel'] as $word) {
        $keyword = new Keyword();
        $keyword->setValue($word);
        $details->addKeyword($keyword);
    }

    $features = new ArticleFeatures();
    $features->setReferenceFeatureSystemName('Example classes');
    $features->setReferenceFeatureGroupName('Screws');

    for ($i = 1; 15 >= $i; ++$i) {
        $value = new FeatureValue();
        $value->setValue('Value ' . $i);
        $feature = new ArticleFeature();
        $feature->setName('Feature ' . $i);
        $feature->setValue([$value]);
        $feature->setUnit('MMT');
        $features->addFeature($feature);
    }

    $order = new ArticleOrderDetails();
    $order->setOrderUnit('C62');
    $order->setQuantityMin(10);

    $node = new NewCatalogArticle('SCREW-' . $number);
    $node->setDetail($details);
    $node->addFeatures($features);
    $node->setOrderDetails($order);

    foreach ([0.35, 0.33, 0.29] as $i => $amount) {
        $price = new ArticlePrice();
        $price->setType('net_list');
        $price->setPrice($amount);
        $price->setCurrency('EUR');
        $price->setLowerBound(10 ** $i);
        $node->addPrice($price);
    }

    for ($i = 1; 3 >= $i; ++$i) {
        $mime = new Mime();
        $mime->setType('image/jpeg');
        $mime->setSource('screw-' . $number . '-' . $i . '.jpg');
        $mime->setPurpose('normal');
        $mime->setOrder((string) $i);
        $node->addMime($mime);
    }

    return $node;
};

$catalog = new Catalog();
$catalog->setLanguage('eng');
$catalog->setId('SCREWS');
$catalog->setVersion('1.0');

$supplier = new Supplier();
$supplier->setName('Example Ltd.');

$header = new Header();
$header->setCatalog($catalog);
$header->setSupplier($supplier);

$document = new Document();
$document->setHeader($header);
$document->setNewCatalog(new NewCatalog());

$start = hrtime(true);

if ('string' === $mode) {
    for ($i = 1; $i <= $count; ++$i) {
        $document->getNewCatalog()->addArticle($article($i));
    }

    $size = strlen((new DocumentBuilder())->setDocument($document)->toString());
} else {
    $file = (string) tempnam(sys_get_temp_dir(), 'bmecat');
    $articles = static function () use ($article, $count): Generator {
        for ($i = 1; $i <= $count; ++$i) {
            yield $article($i);
        }
    };
    (new CatalogWriter(new DocumentBuilder()))->write($file, $document, $articles(), [], 'validate' === $mode ? static fn (): bool => true : null);
    $size = (int) filesize($file);
    unlink($file);
}

// what the system says: memory_get_peak_usage() does not see the memory of libxml
preg_match('/^VmHWM:\s+(\d+)/m', (string) file_get_contents('/proc/self/status'), $memory);
printf("%d articles, %s: %.1f s, %.0f MB memory, %.1f MB file\n", $count, $mode, (hrtime(true) - $start) / 1e9, (int) ($memory[1] ?? 0) / 1024, $size / 1024 ** 2);
