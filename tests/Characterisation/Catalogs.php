<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Tests\Characterisation;

use TemplateProvider\BMEcat\Node\ArticleDetails;
use TemplateProvider\BMEcat\Node\ArticleFeature;
use TemplateProvider\BMEcat\Node\ArticleFeatures;
use TemplateProvider\BMEcat\Node\ArticleOrderDetails;
use TemplateProvider\BMEcat\Node\ArticlePrice;
use TemplateProvider\BMEcat\Node\ArticleToCatalogGroupMap;
use TemplateProvider\BMEcat\Node\Buyer;
use TemplateProvider\BMEcat\Node\Catalog;
use TemplateProvider\BMEcat\Node\CatalogGroupSystem;
use TemplateProvider\BMEcat\Node\CatalogStructure;
use TemplateProvider\BMEcat\Node\DateTime;
use TemplateProvider\BMEcat\Node\Document;
use TemplateProvider\BMEcat\Node\FeatureValue;
use TemplateProvider\BMEcat\Node\Header;
use TemplateProvider\BMEcat\Node\Keyword;
use TemplateProvider\BMEcat\Node\Mime;
use TemplateProvider\BMEcat\Node\NewCatalog;
use TemplateProvider\BMEcat\Node\NewCatalogArticle;
use TemplateProvider\BMEcat\Node\SpecialTreatmentClass;
use TemplateProvider\BMEcat\Node\Supplier;

/**
 * The catalog of an invented shop, with what real product data brings along: markup, line breaks, empty texts, zeros.
 */
final class Catalogs
{
    public static function shop(): Document
    {
        $document = new Document();
        $document->setHeader(self::header());
        $document->setNewCatalog(self::newCatalog());

        return $document;
    }

    private static function header(): Header
    {
        $dateTime = new DateTime();
        $dateTime->setDate('2024-02-29');
        $dateTime->setTime('23:59:59');

        $catalog = new Catalog();
        $catalog->setLanguage('deu');
        $catalog->setId('EXAMPLE');
        $catalog->setVersion('1.0');
        $catalog->setDateTime($dateTime);
        $catalog->setName('Schrauben & Dübel');
        $catalog->setCurrency('EUR');

        $buyer = new Buyer();
        $buyer->setName('Marketplace');

        $supplier = new Supplier();
        $supplier->setName('Example Ltd.');

        $header = new Header();
        $header->setGeneratorInfo('Example Generator 2.0');
        $header->setCatalog($catalog);
        $header->setSupplier($supplier);
        $header->setBuyer($buyer);

        return $header;
    }

    private static function newCatalog(): NewCatalog
    {
        $groupSystem = new CatalogGroupSystem();
        $groupSystem->setGroupSystemId('1');
        $groupSystem->setCatalogSystemName('Example groups');
        $groupSystem->setCatalogStructures([
            self::structure('root', '1', '0', 'Root', null),
            self::structure('node', '2', '1', 'Fasteners', 'https://shop.example/fasteners.jpg'),
            self::structure('leaf', '3', '2', 'Screws <M8>', ''),
        ]);

        $newCatalog = new NewCatalog();
        $newCatalog->setCatalogGroupSystems([$groupSystem]);
        $newCatalog->addArticle(self::completeArticle());
        $newCatalog->addArticle(self::sparseArticle());

        $maps = [];

        foreach ([['SCREW-8', '2'], ['SCREW-8', '3'], ['0815', '3']] as [$article, $group]) {
            $map = new ArticleToCatalogGroupMap();
            $map->setArtId($article);
            $map->setCatalogGroupId($group);
            $maps[] = $map;
        }

        $newCatalog->setArticleToCatalogGroups($maps);

        return $newCatalog;
    }

    private static function structure(string $type, string $id, string $parent, string $name, ?string $image): CatalogStructure
    {
        $structure = new CatalogStructure();
        $structure->setType($type);
        $structure->setGroupId($id);
        $structure->setGroupName($name);
        $structure->setParentId($parent);
        $structure->setGroupOrder('0');

        if (null !== $image) {
            $mime = new Mime();
            $mime->setType('image/jpeg');
            $mime->setSource($image);
            $structure->setMimes([$mime]);
        }

        return $structure;
    }

    private static function completeArticle(): NewCatalogArticle
    {
        $details = new ArticleDetails();
        $details->setDescriptionShort('Screw M8 × 40 "zinc" & washer');
        $details->setDescriptionLong("<p>Strong &amp; stainless.</p>\r\n<ul><li>40 mm</li></ul> ]]> ü € 😀");
        $details->setEan('4006381333931');
        $details->setManufacturerAid('M8-40');
        $details->setManufacturerName("O'Brien & Söhne");
        $details->setDeliveryTime(3);
        $details->setSpecialTreatmentClasses([self::treatment('GHSSIGNAL', 'W'), self::treatment('GHS', 'GHS07')]);
        $details->setKeywords([self::keyword('screw'), self::keyword(' M8'), self::keyword('')]);
        $details->setArticleOrder(17);

        $eclass = new ArticleFeatures();
        $eclass->setReferenceFeatureGroupName('ECLASS-5.1');
        $eclass->setReferenceFeatureGroupId('23110101');

        $features = new ArticleFeatures();
        $features->addFeature(self::feature('Material', 'Steel', '1'));
        $features->addFeature(self::feature('Length <mm>', '40', '2'));

        $orderDetails = new ArticleOrderDetails();
        $orderDetails->setOrderUnit('PK');
        $orderDetails->setContentUnit('C62');
        $orderDetails->setNoCuPerOu(100.0);
        $orderDetails->setQuantityMin(5);

        $article = new NewCatalogArticle('SCREW-8');
        $article->setDetail($details);
        $article->setFeatures([$eclass, $features]);
        $article->setOrderDetails($orderDetails);
        $article->addPrice(self::price('net_list', 1234.5, 0.19, 1));
        $article->addPrice(self::price('net_customer', 0.07, 0.07, 100));
        $article->addMime(self::mime('image/jpg', 'https://shop.example/screw.jpg?a=1&b=2', 'Screw', 'normal', '1'));
        $article->addMime(self::mime('application/pdf', '/media/screw.pdf', '', 'data_sheet', '0'));

        return $article;
    }

    /**
     * What is left when a product has hardly any data.
     */
    private static function sparseArticle(): NewCatalogArticle
    {
        $details = new ArticleDetails();
        $details->setDescriptionShort('');
        $details->setDescriptionLong('');
        $details->setEan('');
        $details->setManufacturerAid('');
        $details->setManufacturerName('');
        $details->setDeliveryTime(0);
        $details->setSpecialTreatmentClasses([]);
        $details->setKeywords([]);
        $details->setArticleOrder(0);

        $orderDetails = new ArticleOrderDetails();
        $orderDetails->setOrderUnit('');
        $orderDetails->setQuantityMin(0);

        $article = new NewCatalogArticle('0815');
        $article->setDetail($details);
        $article->setFeatures([new ArticleFeatures()]);
        $article->setOrderDetails($orderDetails);

        return $article;
    }

    private static function treatment(string $type, string $value): SpecialTreatmentClass
    {
        $treatment = new SpecialTreatmentClass();
        $treatment->setType($type);
        $treatment->setValue($value);

        return $treatment;
    }

    private static function keyword(string $value): Keyword
    {
        $keyword = new Keyword();
        $keyword->setValue($value);

        return $keyword;
    }

    private static function feature(string $name, string $value, string $order): ArticleFeature
    {
        $featureValue = new FeatureValue();
        $featureValue->setValue($value);

        $feature = new ArticleFeature();
        $feature->setName($name);
        $feature->setValue([$featureValue]);
        $feature->setOrder($order);

        return $feature;
    }

    private static function price(string $type, float $amount, float $tax, float $lowerBound): ArticlePrice
    {
        $price = new ArticlePrice();
        $price->setType($type);
        $price->setPrice($amount);
        $price->setCurrency('EUR');
        $price->setTax($tax);
        $price->setLowerBound($lowerBound);

        return $price;
    }

    private static function mime(string $type, string $source, string $description, string $purpose, string $order): Mime
    {
        $mime = new Mime();
        $mime->setType($type);
        $mime->setSource($source);
        $mime->setDescription($description);
        $mime->setPurpose($purpose);
        $mime->setOrder($order);

        return $mime;
    }
}
