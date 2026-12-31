<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Xml;

use LogicException;
use TemplateProvider\BMEcat\Exception\InvalidNumberException;
use TemplateProvider\BMEcat\Node\Address;
use TemplateProvider\BMEcat\Node\Agreement;
use TemplateProvider\BMEcat\Node\AllowedValue;
use TemplateProvider\BMEcat\Node\AllowedValueIdRef;
use TemplateProvider\BMEcat\Node\AllowedValues;
use TemplateProvider\BMEcat\Node\ArticleDetails;
use TemplateProvider\BMEcat\Node\ArticleFeature;
use TemplateProvider\BMEcat\Node\ArticleFeatures;
use TemplateProvider\BMEcat\Node\ArticleOrderDetails;
use TemplateProvider\BMEcat\Node\ArticlePrice;
use TemplateProvider\BMEcat\Node\ArticlePriceDetail;
use TemplateProvider\BMEcat\Node\ArticleReference;
use TemplateProvider\BMEcat\Node\ArticleStatus;
use TemplateProvider\BMEcat\Node\ArticleToCatalogGroupMap;
use TemplateProvider\BMEcat\Node\Buyer;
use TemplateProvider\BMEcat\Node\BuyerAid;
use TemplateProvider\BMEcat\Node\BuyerId;
use TemplateProvider\BMEcat\Node\Catalog;
use TemplateProvider\BMEcat\Node\CatalogGroupSystem;
use TemplateProvider\BMEcat\Node\CatalogStructure;
use TemplateProvider\BMEcat\Node\ClassificationGroup;
use TemplateProvider\BMEcat\Node\ClassificationGroupFeatureTemplate;
use TemplateProvider\BMEcat\Node\ClassificationGroupFeatureTemplates;
use TemplateProvider\BMEcat\Node\ClassificationGroups;
use TemplateProvider\BMEcat\Node\ClassificationGroupSynonyms;
use TemplateProvider\BMEcat\Node\ClassificationSystem;
use TemplateProvider\BMEcat\Node\ClassificationSystemFeatureTemplate;
use TemplateProvider\BMEcat\Node\ClassificationSystemFeatureTemplates;
use TemplateProvider\BMEcat\Node\ClassificationSystemLevelName;
use TemplateProvider\BMEcat\Node\ClassificationSystemLevelNames;
use TemplateProvider\BMEcat\Node\DateTime;
use TemplateProvider\BMEcat\Node\Document;
use TemplateProvider\BMEcat\Node\FeatureAllowedValues;
use TemplateProvider\BMEcat\Node\FeatureGroup;
use TemplateProvider\BMEcat\Node\FeatureSystem;
use TemplateProvider\BMEcat\Node\FeatureTemplate;
use TemplateProvider\BMEcat\Node\FeatureValue;
use TemplateProvider\BMEcat\Node\Header;
use TemplateProvider\BMEcat\Node\Keyword;
use TemplateProvider\BMEcat\Node\Mime;
use TemplateProvider\BMEcat\Node\NewCatalog;
use TemplateProvider\BMEcat\Node\NewCatalogArticle;
use TemplateProvider\BMEcat\Node\NodeInterface;
use TemplateProvider\BMEcat\Node\PriceFlag;
use TemplateProvider\BMEcat\Node\PublicKey;
use TemplateProvider\BMEcat\Node\SpecialTreatmentClass;
use TemplateProvider\BMEcat\Node\Supplier;
use TemplateProvider\BMEcat\Node\SupplierId;
use TemplateProvider\BMEcat\Node\Synonym;
use TemplateProvider\BMEcat\Node\Territory;
use TemplateProvider\BMEcat\Node\Unit;
use TemplateProvider\BMEcat\Node\Units;
use TemplateProvider\BMEcat\Node\UpdatePrices;
use TemplateProvider\BMEcat\Node\UpdatePricesArticle;
use TemplateProvider\BMEcat\Node\UpdateProducts;
use TemplateProvider\BMEcat\Node\UpdateProductsArticle;
use TemplateProvider\BMEcat\Node\Variant;
use TemplateProvider\BMEcat\Node\Variants;
use TemplateProvider\BMEcat\Type\AddressType;
use TemplateProvider\BMEcat\Type\DateTimeType;

/**
 * Turns nodes into elements: one method for every node, with its elements in the order and with the names of 1.x.
 *
 * StandardForm makes BMEcat 1.2 out of it.
 *
 * @internal
 */
final readonly class NodeMapper
{
    public function map(NodeInterface $node): Element
    {
        return match (true) {
            $node instanceof NewCatalogArticle => $this->newCatalogArticle($node),
            $node instanceof UpdateProductsArticle => $this->updateProductsArticle($node),
            $node instanceof UpdatePricesArticle => $this->updatePricesArticle($node),
            $node instanceof ArticleToCatalogGroupMap => $this->articleToCatalogGroupMap($node),
            $node instanceof Document => $this->document($node),
            $node instanceof Address => $this->address($node),
            $node instanceof Agreement => $this->agreement($node),
            $node instanceof AllowedValue => $this->allowedValue($node),
            $node instanceof AllowedValueIdRef => $this->allowedValueIdRef($node),
            $node instanceof AllowedValues => $this->allowedValues($node),
            $node instanceof ArticleDetails => $this->articleDetails($node),
            $node instanceof ArticleFeature => $this->articleFeature($node),
            $node instanceof ArticleFeatures => $this->articleFeatures($node),
            $node instanceof ArticleOrderDetails => $this->articleOrderDetails($node),
            $node instanceof ArticlePrice => $this->articlePrice($node),
            $node instanceof ArticlePriceDetail => $this->articlePriceDetail($node),
            $node instanceof ArticleReference => $this->articleReference($node),
            $node instanceof ArticleStatus => $this->articleStatus($node),
            $node instanceof Buyer => $this->buyer($node),
            $node instanceof BuyerAid => $this->buyerAid($node),
            $node instanceof BuyerId => $this->buyerId($node),
            $node instanceof Catalog => $this->catalog($node),
            $node instanceof CatalogGroupSystem => $this->catalogGroupSystem($node),
            $node instanceof CatalogStructure => $this->catalogStructure($node),
            $node instanceof ClassificationGroup => $this->classificationGroup($node),
            $node instanceof ClassificationGroupFeatureTemplate => $this->classificationGroupFeatureTemplate($node),
            $node instanceof ClassificationGroupFeatureTemplates => $this->classificationGroupFeatureTemplates($node),
            $node instanceof ClassificationGroupSynonyms => $this->classificationGroupSynonyms($node),
            $node instanceof ClassificationGroups => $this->classificationGroups($node),
            $node instanceof ClassificationSystem => $this->classificationSystem($node),
            $node instanceof ClassificationSystemFeatureTemplate => $this->classificationSystemFeatureTemplate($node),
            $node instanceof ClassificationSystemFeatureTemplates => $this->classificationSystemFeatureTemplates($node),
            $node instanceof ClassificationSystemLevelName => $this->classificationSystemLevelName($node),
            $node instanceof ClassificationSystemLevelNames => $this->classificationSystemLevelNames($node),
            $node instanceof DateTime => $this->dateTime($node, DateTimeType::Generation),
            $node instanceof FeatureAllowedValues => $this->featureAllowedValues($node),
            $node instanceof FeatureGroup => $this->featureGroup($node),
            $node instanceof FeatureSystem => $this->featureSystem($node),
            $node instanceof FeatureTemplate => $this->featureTemplate($node),
            $node instanceof FeatureValue => $this->featureValue($node),
            $node instanceof Header => $this->header($node),
            $node instanceof Keyword => $this->keyword($node),
            $node instanceof Mime => $this->mime($node),
            $node instanceof NewCatalog => $this->newCatalog($node),
            $node instanceof PriceFlag => $this->priceFlag($node),
            $node instanceof PublicKey => $this->publicKey($node),
            $node instanceof SpecialTreatmentClass => $this->specialTreatmentClass($node),
            $node instanceof Supplier => $this->supplier($node),
            $node instanceof SupplierId => $this->supplierId($node->getValue(), $node->getType()),
            $node instanceof Synonym => $this->synonym($node),
            $node instanceof Territory => $this->territory($node),
            $node instanceof Unit => $this->unit($node),
            $node instanceof Units => $this->units($node),
            $node instanceof UpdatePrices => $this->updatePrices($node),
            $node instanceof UpdateProducts => $this->updateProducts($node),
            $node instanceof Variant => $this->variant($node),
            $node instanceof Variants => $this->variants($node),
            default => throw new LogicException('BMEcat has no element for ' . $node::class . '.'),
        };
    }

    private function document(Document $node): Element
    {
        $transaction = $node->getTransaction();
        $name = match (true) {
            $transaction instanceof UpdateProducts => 'update_products',
            $transaction instanceof UpdatePrices => 'update_prices',
            default => 'new_catalog',
        };

        return $this->element('BMECAT', [
            $node->hasHeader() ? $this->header($node->getHeader()) : null,
            null === $transaction ? null : $this->map($transaction),
        ], [
            'xmlns' => 'http://www.bmecat.org/bmecat/1.2/bmecat_' . $name,
            'version' => $node->getVersion(),
            'xmlns:xsi' => 'http://www.w3.org/2001/XMLSchema-instance',
            'xsi:noNamespaceSchemaLocation' => 'http://www.w3.org/1999/xhtml.xsd',
        ]);
    }

    private function header(Header $node): Element
    {
        return $this->element('HEADER', [
            $this->text('GENERATOR_INFO', $node->getGeneratorInfo()),
            $node->hasCatalog() ? $this->catalog($node->getCatalog()) : null,
            $node->hasSupplier() ? $this->supplier($node->getSupplier()) : null,
            $this->one($node->getBuyer(), $this->buyer(...)),
            ...$this->each($node->getAgreements(), $this->agreement(...)),
        ]);
    }

    private function catalog(Catalog $node): Element
    {
        return $this->element('CATALOG', [
            $this->text('CATALOG_ID', $node->getId()),
            $this->text('CATALOG_VERSION', $node->getVersion()),
            $this->text('LANGUAGE', $node->getLanguage()),
            $this->text('CATALOG_NAME', $node->getName()),
            $this->dateTime($node->getDateTime(), DateTimeType::Generation),
            ...$this->each($node->getTerritories(), $this->territory(...)),
            $this->text('CURRENCY', $node->getCurrency()),
            $this->text('MIME_ROOT', $node->getMimeRoot()),
            $this->one($node->getPriceFlag(), $this->priceFlag(...)),
        ]);
    }

    private function priceFlag(PriceFlag $node): Element
    {
        return new Element('PRICE_FLAG', ['type' => $node->getType()], $this->format($node->isValue()));
    }

    private function territory(Territory $node): Element
    {
        return $this->text('TERRITORY', $node->getValue());
    }

    /**
     * @param DateTimeType $type for this place, unless the node has got another one than the default
     *
     * @return ($node is null ? null : Element)
     */
    private function dateTime(?DateTime $node, DateTimeType $type): ?Element
    {
        return $node instanceof DateTime ? $this->element('DATETIME', [
            $this->text('DATE', $node->getDate()),
            $this->text('TIME', $node->getTime()),
            $this->text('TIMEZONE', $node->getTimezone()),
        ], [
            'type' => DateTimeType::Generation->value === $node->getType() ? $type->value : $node->getType(),
        ]) : null;
    }

    private function agreement(Agreement $node): Element
    {
        return $this->element('AGREEMENT', [
            $this->text('AGREEMENT_ID', $node->getId()),
            $this->dateTime($node->getDateTimeStart(), DateTimeType::AgreementStart),
            $this->dateTime($node->getDateTimeEnd(), DateTimeType::AgreementEnd),
        ]);
    }

    private function supplier(Supplier $node): Element
    {
        return $this->element('SUPPLIER', [
            null === $node->getId() ? null : $this->supplierId($node->getId(), $node->getIdType()),
            $this->text('SUPPLIER_NAME', $node->getName()),
            $this->one($node->getAddress(), fn (Address $address): Element => $this->address($address, AddressType::Supplier)),
            $this->mimeInfo($node->getMimes()),
        ]);
    }

    private function supplierId(string $value, ?string $type): Element
    {
        return $this->text('SUPPLIER_ID', $value, ['type' => $type]);
    }

    private function buyer(Buyer $node): Element
    {
        return $this->element('BUYER', [
            $this->one($node->getId(), $this->buyerId(...)),
            $this->text('BUYER_NAME', $node->getName()),
            $this->one($node->getAddress(), $this->address(...)),
        ]);
    }

    private function buyerId(BuyerId $node): Element
    {
        return $this->valueOf('BUYER_ID', $node->getValue(), ['type' => $node->getType()]);
    }

    /**
     * @param AddressType $type for this place, unless the node has got another one than the default
     */
    private function address(Address $node, AddressType $type = AddressType::Buyer): Element
    {
        return $this->element('ADDRESS', [
            $this->text('NAME', $node->getName()),
            $this->text('NAME2', $node->getName2()),
            $this->text('NAME3', $node->getName3()),
            $this->text('CONTACT', $node->getContact()),
            $this->text('STREET', $node->getStreet()),
            $this->text('ZIP', $node->getZip()),
            $this->text('BOXNO', $node->getBoxno()),
            $this->text('ZIPBOX', $node->getZipbox()),
            $this->text('CITY', $node->getCity()),
            $this->text('STATE', $node->getState()),
            $this->text('COUNTRY', $node->getCountry()),
            $this->text('PHONE', $node->getPhone()),
            $this->text('FAX', $node->getFax()),
            $this->text('EMAIL', $node->getEmail()),
            $this->text('PUBLIC_KEY', $node->getPublicKey()),
            $this->text('URL', $node->getUrl()),
            $this->text('ADDRESS_REMARKS', $node->getAddressRemarks()),
        ], [
            'type' => AddressType::Buyer->value === $node->getType() ? $type->value : $node->getType(),
        ]);
    }

    private function publicKey(PublicKey $node): Element
    {
        return $this->valueOf('PUBLIC_KEY', $node->getValue(), ['type' => $node->getType()]);
    }

    private function newCatalog(NewCatalog $node): Element
    {
        return $this->element('T_NEW_CATALOG', [
            ...$this->each($node->getFeaturesSystems(), $this->featureSystem(...)),
            ...$this->each($node->getClassificationSystems(), $this->classificationSystem(...)),
            ...$this->each($node->getArticles(), $this->newCatalogArticle(...)),
            ...$this->each($node->getCatalogGroupSystems(), $this->catalogGroupSystem(...)),
            ...$this->each($node->getArticleToCatalogGroups(), $this->articleToCatalogGroupMap(...)),
        ]);
    }

    private function updateProducts(UpdateProducts $node): Element
    {
        return $this->element('T_UPDATE_PRODUCTS', [
            ...$this->each($node->getArticles(), $this->updateProductsArticle(...)),
            ...$this->each($node->getArticleToCatalogGroups(), $this->articleToCatalogGroupMap(...)),
        ], ['prev_version' => $this->format($node->getPreviousVersion())]);
    }

    private function updatePrices(UpdatePrices $node): Element
    {
        return $this->element('T_UPDATE_PRICES', $this->each($node->getArticles(), $this->updatePricesArticle(...)), [
            'prev_version' => $this->format($node->getPreviousVersion()),
        ]);
    }

    private function newCatalogArticle(NewCatalogArticle $node): Element
    {
        return $this->element('ARTICLE', [
            ...$this->articleContent($node),
            $this->text('SUPPLIER_AID', $node->getId()),
        ]);
    }

    private function updateProductsArticle(UpdateProductsArticle $node): Element
    {
        return $this->element('ARTICLE', [
            $node->hasId() ? $this->text('SUPPLIER_AID', $node->getId()) : null,
            ...$this->articleContent($node),
        ], ['mode' => $node->getMode()]);
    }

    /**
     * @return list<null|Element>
     */
    private function articleContent(NewCatalogArticle|UpdateProductsArticle $node): array
    {
        return [
            $node->hasDetail() ? $this->articleDetails($node->getDetail()) : null,
            ...$this->each($node->getFeatures(), $this->articleFeatures(...)),
            $node->hasOrderDetails() ? $this->articleOrderDetails($node->getOrderDetails()) : null,
            ...$this->prices($node),
            $this->mimeInfo($node->getMimes()),
            ...$this->each($node->getArticleReferences(), $this->articleReference(...)),
        ];
    }

    private function updatePricesArticle(UpdatePricesArticle $node): Element
    {
        return $this->element('ARTICLE', [
            $node->hasId() ? $this->text('SUPPLIER_AID', $node->getId()) : null,
            ...$this->prices($node),
        ]);
    }

    /**
     * @return list<null|Element>
     */
    private function prices(NewCatalogArticle|UpdatePricesArticle|UpdateProductsArticle $node): array
    {
        return [
            $this->wrap('ARTICLE_PRICE_DETAILS', $this->each($node->getPrices(), $this->articlePrice(...))),
            ...$this->each($node->getPriceDetails(), $this->articlePriceDetail(...)),
        ];
    }

    private function articleDetails(ArticleDetails $node): Element
    {
        return $this->element('ARTICLE_DETAILS', [
            $node->hasDescriptionShort() ? $this->text('DESCRIPTION_SHORT', $node->getDescriptionShort()) : null,
            $this->text('DESCRIPTION_LONG', $node->getDescriptionLong()),
            $this->text('EAN', $node->getEan()),
            $this->text('SUPPLIER_ALT_AID', $node->getSupplierAltAid()),
            ...$this->each($node->getBuyerAids(), $this->buyerAid(...)),
            $this->text('MANUFACTURER_AID', $node->getManufacturerAid()),
            $this->text('MANUFACTURER_NAME', $node->getManufacturerName()),
            $this->text('MANUFACTURER_TYPE_DESCR', $node->getManufacturerTypeDescription()),
            $this->text('ERP_GROUP_BUYER', $node->getErpGroupBuyer()),
            $this->text('ERP_GROUP_SUPPLIER', $node->getErpGroupSupplier()),
            $this->plain('DELIVERY_TIME', $node->getDeliveryTime()),
            ...$this->each($node->getSpecialTreatmentClasses(), $this->specialTreatmentClass(...)),
            ...$this->each($node->getKeywords(), $this->keyword(...)),
            $this->text('REMARKS', $node->getRemarks()),
            $this->text('SEGMENT', $node->getSegment()),
            $this->plain('ARTICLE_ORDER', $node->getArticleOrder()),
            ...$this->each($node->getArticleStatus(), $this->articleStatus(...)),
        ]);
    }

    private function buyerAid(BuyerAid $node): Element
    {
        return $this->text('BUYER_AID', $node->getValue(), ['type' => $node->getType()]);
    }

    private function specialTreatmentClass(SpecialTreatmentClass $node): Element
    {
        return $this->text('SPECIAL_TREATMENT_CLASS', $node->getValue(), ['type' => $node->getType()]);
    }

    private function keyword(Keyword $node): Element
    {
        return $this->text('KEYWORD', $node->getValue());
    }

    private function articleStatus(ArticleStatus $node): Element
    {
        return $this->text('ARTICLE_STATUS', $node->getValue(), ['type' => $node->getType()]);
    }

    private function articleFeatures(ArticleFeatures $node): Element
    {
        return $this->element('ARTICLE_FEATURES', [
            $this->text('REFERENCE_FEATURE_SYSTEM_NAME', $node->getReferenceFeatureSystemName()),
            $this->text('REFERENCE_FEATURE_GROUP_NAME', $node->getReferenceFeatureGroupName()),
            $this->text('REFERENCE_FEATURE_GROUP_ID', $node->getReferenceFeatureGroupId()),
            ...$this->each($node->getFeatures(), $this->articleFeature(...)),
        ]);
    }

    private function articleFeature(ArticleFeature $node): Element
    {
        return $this->element('FEATURE', [
            $this->text('FNAME', $node->getName()),
            ...$this->variantsOrValues($node),
            $this->text('FUNIT', $node->getUnit()),
            $this->text('FORDER', $node->getOrder()),
            $this->text('FDESCR', $node->getDescription()),
            $this->text('FVALUE_DETAILS', $node->getValueDetails()),
        ]);
    }

    /**
     * BMEcat allows only one of them.
     *
     * @return list<null|Element>
     */
    private function variantsOrValues(ArticleFeature $node): array
    {
        if ($node->getVariantList() instanceof Variants) {
            return [$this->variants($node->getVariantList())];
        }

        $values = $this->each($node->getValue(), $this->featureValue(...));

        return [] === $values || !\in_array($node->getVariants(), [null, '', '0'], true) ? [$this->text('VARIANTS', $node->getVariants())] : $values;
    }

    private function featureValue(FeatureValue $node): Element
    {
        return $this->text('FVALUE', $node->getValue());
    }

    private function variants(Variants $node): Element
    {
        return $this->element('VARIANTS', [
            ...$this->each($node->getVariants(), $this->variant(...)),
            $this->plain('VORDER', $node->getArticleOrder()),
        ]);
    }

    private function variant(Variant $node): Element
    {
        return $this->element('VARIANT', [
            $node->hasValue() ? $this->text('FVALUE', $node->getValue()) : null,
            $this->text('SUPPLIER_AID_SUPPLEMENT', $node->getSupplierAidSupplement()),
        ]);
    }

    private function articleOrderDetails(ArticleOrderDetails $node): Element
    {
        return $this->element('ARTICLE_ORDER_DETAILS', [
            $this->text('ORDER_UNIT', $node->getOrderUnit()),
            $this->text('CONTENT_UNIT', $node->getContentUnit()),
            $this->plain('NO_CU_PER_OU', $node->getNoCuPerOu()),
            $this->plain('PRICE_QUANTITY', $node->getPriceQuantity()),
            $this->plain('QUANTITY_MIN', $node->getQuantityMin()),
            $this->plain('QUANTITY_INTERVAL', $node->getQuantityInterval()),
        ]);
    }

    private function articlePriceDetail(ArticlePriceDetail $node): Element
    {
        return $this->element('ARTICLE_PRICE_DETAILS', [
            $this->dateTime($node->getDateTimeStart(), DateTimeType::ValidStart),
            $this->dateTime($node->getDateTimeEnd(), DateTimeType::ValidEnd),
            $this->plain('DAILY_PRICE', $node->getDailyPrice()),
            ...$this->each($node->getPrices(), $this->articlePrice(...)),
        ]);
    }

    private function articlePrice(ArticlePrice $node): Element
    {
        return $this->element('ARTICLE_PRICE', [
            $this->plain('PRICE_AMOUNT', $node->getPrice()),
            $this->text('PRICE_CURRENCY', $node->getCurrency()),
            $this->plain('TAX', $node->getTax()),
            $this->plain('PRICE_FACTOR', $node->getPriceFactor()),
            $this->plain('LOWER_BOUND', $node->getLowerBound()),
            ...$this->each($node->getTerritories(), $this->territory(...)),
        ], ['price_type' => $node->getType()]);
    }

    /**
     * @param null|array<Mime> $mimes
     */
    private function mimeInfo(?array $mimes): ?Element
    {
        return $this->wrap('MIME_INFO', $this->each($mimes, $this->mime(...)));
    }

    private function mime(Mime $node): Element
    {
        return $this->element('MIME', [
            $this->text('MIME_TYPE', $node->getType()),
            $this->text('MIME_SOURCE', $node->getSource()),
            $this->text('MIME_DESCR', $node->getDescription()),
            $this->text('MIME_ALT', $node->getAlternateDescription()),
            $this->text('MIME_PURPOSE', $node->getPurpose()),
            $this->text('MIME_ORDER', $node->getOrder()),
        ]);
    }

    private function articleReference(ArticleReference $node): Element
    {
        return $this->element('ARTICLE_REFERENCE', [
            $this->text('ART_ID_TO', $node->getArtIdTo()),
            $this->text('CATALOG_ID', $node->getCatalogId()),
            $this->text('CATALOG_VERSION', $node->getCatalogVersion()),
        ], ['type' => $node->getType(), 'quantity' => $this->format($node->getQuantity())]);
    }

    private function catalogGroupSystem(CatalogGroupSystem $node): Element
    {
        return $this->element('CATALOG_GROUP_SYSTEM', [
            $this->text('GROUP_SYSTEM_ID', $node->getGroupSystemId()),
            $this->text('CATALOG_SYSTEM_NAME', $node->getCatalogSystemName()),
            ...$this->each($node->getCatalogStructures(), $this->catalogStructure(...)),
            $this->text('CATALOG_SYSTEM_DESCRIPTION', $node->getCatalogSystemDescription()),
        ]);
    }

    private function catalogStructure(CatalogStructure $node): Element
    {
        return $this->element('CATALOG_STRUCTURE', [
            $this->text('GROUP_ID', $node->getGroupId()),
            $this->text('GROUP_NAME', $node->getGroupName()),
            $this->text('GROUP_DESCRIPTION', $node->getGroupDescription()),
            $this->text('PARENT_ID', $node->getParentId()),
            $this->text('GROUP_ORDER', $node->getGroupOrder()),
            $this->mimeInfo($node->getMimes()),
            ...$this->each($node->getKeywords(), $this->keyword(...)),
        ], ['type' => $node->getType()]);
    }

    private function articleToCatalogGroupMap(ArticleToCatalogGroupMap $node): Element
    {
        return $this->element('ARTICLE_TO_CATALOGGROUP_MAP', [
            $this->text('ART_ID', $node->getArtId()),
            $this->text('CATALOG_GROUP_ID', $node->getCatalogGroupId()),
            $this->text('ARTICLE_TO_CATALOGGROUP_MAP_ORDER', $node->getArticleToCatalogGroupMapOrder()),
        ], ['mode' => $node->getMode()]);
    }

    private function featureSystem(FeatureSystem $node): Element
    {
        return $this->element('FEATURE_SYSTEM', [
            $this->text('FEATURE_SYSTEM_NAME', $node->getFeatureSystemName()),
            $this->text('FEATURE_SYSTEM_DESCR', $node->getFeatureSystemDescription()),
            ...$this->each($node->getFeatureGroup(), $this->featureGroup(...)),
        ]);
    }

    private function featureGroup(FeatureGroup $node): Element
    {
        return $this->element('FEATURE_GROUP', [
            $this->text('FEATURE_GROUP_ID', $node->getFeatureGroupId()),
            $this->text('FEATURE_GROUP_NAME', $node->getFeatureGroupName()),
            ...$this->each($node->getFeatureTemplates(), $this->featureTemplate(...)),
            $this->text('FEATURE_GROUP_DESCR', $node->getFeatureGroupDescription()),
        ]);
    }

    private function featureTemplate(FeatureTemplate $node): Element
    {
        return $this->element('FEATURE_TEMPLATE', [
            $this->text('FT_NAME', $node->getName()),
            $this->text('FT_UNIT', $node->getUnit()),
            $this->text('FT_ORDER', $this->format($node->getOrder())),
        ], ['type' => $node->getType()]);
    }

    private function classificationSystem(ClassificationSystem $node): Element
    {
        return $this->element('CLASSIFICATION_SYSTEM', [
            $this->text('CLASSIFICATION_SYSTEM_NAME', $node->getName()),
            $this->text('CLASSIFICATION_SYSTEM_FULLNAME', $node->getFullName()),
            $this->text('CLASSIFICATION_SYSTEM_VERSION', $node->getVersion()),
            $this->text('CLASSIFICATION_SYSTEM_DESCR', $node->getDescription()),
            $this->plain('CLASSIFICATION_SYSTEM_LEVELS', $node->getLevels()),
            $this->one($node->getLevelNames(), $this->classificationSystemLevelNames(...)),
            $this->one($node->getAllowedValues(), $this->allowedValues(...)),
            $this->one($node->getUnits(), $this->units(...)),
            $this->one($node->getClassificationSystemFeatureTemplates(), $this->classificationSystemFeatureTemplates(...)),
            $this->one($node->getClassificationGroups(), $this->classificationGroups(...)),
        ]);
    }

    private function classificationSystemLevelNames(ClassificationSystemLevelNames $node): Element
    {
        return $this->element('CLASSIFICATION_SYSTEM_LEVEL_NAMES', $this->each($node->getLevelName(), $this->classificationSystemLevelName(...)));
    }

    private function classificationSystemLevelName(ClassificationSystemLevelName $node): Element
    {
        return $this->text('CLASSIFICATION_SYSTEM_LEVEL_NAME', $node->getValue(), ['level' => $this->format($node->getLevel())]);
    }

    private function allowedValues(AllowedValues $node): Element
    {
        return $this->element('ALLOWED_VALUES', $this->each($node->getAllowedValues(), $this->allowedValue(...)));
    }

    private function allowedValue(AllowedValue $node): Element
    {
        return $this->element('ALLOWED_VALUE', [
            $this->text('ALLOWED_VALUE_ID', $node->getId()),
            $this->text('ALLOWED_VALUE_NAME', $node->getName()),
            $this->text('ALLOWED_VALUE_DESCR', $node->getDescription()),
        ]);
    }

    private function units(Units $node): Element
    {
        return $this->element('UNITS', $this->each($node->getUnits(), $this->unit(...)));
    }

    private function unit(Unit $node): Element
    {
        return $this->element('UNIT', [
            $this->text('UNIT_ID', $node->getId()),
            $this->text('UNIT_NAME', $node->getName()),
            $this->text('UNIT_DESCR', $node->getDescription()),
        ], ['system' => $node->getSystem()]);
    }

    private function classificationSystemFeatureTemplates(ClassificationSystemFeatureTemplates $node): Element
    {
        return $this->element('CLASSIFICATION_SYSTEM_FEATURE_TEMPLATES', $this->each($node->getFeatureTemplates(), $this->classificationSystemFeatureTemplate(...)));
    }

    private function classificationSystemFeatureTemplate(ClassificationSystemFeatureTemplate $node): Element
    {
        return $this->element('CLASSIFICATION_SYSTEM_FEATURE_TEMPLATE', [
            $this->text('FT_ID', $node->getId()),
            $this->text('FT_NAME', $node->getName()),
            $this->text('FT_DESCR', $node->getDescription()),
        ]);
    }

    private function classificationGroups(ClassificationGroups $node): Element
    {
        return $this->element('CLASSIFICATION_GROUPS', $this->each($node->getClassificationGroups(), $this->classificationGroup(...)));
    }

    private function classificationGroup(ClassificationGroup $node): Element
    {
        return $this->element('CLASSIFICATION_GROUP', [
            $this->text('CLASSIFICATION_GROUP_ID', $node->getId()),
            $this->text('CLASSIFICATION_GROUP_NAME', $node->getName()),
            $this->text('CLASSIFICATION_GROUP_DESCR', $node->getDescription()),
            $this->one($node->getClassificationGroupsSynonyms(), $this->classificationGroupSynonyms(...)),
            $this->one($node->getClassificationGroupsFeatureTemplates(), $this->classificationGroupFeatureTemplates(...)),
            $this->text('CLASSIFICATION_GROUP_PARENT_ID', $node->getParentId()),
        ], ['type' => $node->getType(), 'level' => $this->format($node->getLevel())]);
    }

    private function classificationGroupSynonyms(ClassificationGroupSynonyms $node): Element
    {
        return $this->element('CLASSIFICATION_GROUP_SYNONYMS', $this->each($node->getSynonyms(), $this->synonym(...)));
    }

    private function synonym(Synonym $node): Element
    {
        return $this->text('SYNONYM', $node->getValue());
    }

    private function classificationGroupFeatureTemplates(ClassificationGroupFeatureTemplates $node): Element
    {
        return $this->element('CLASSIFICATION_GROUP_FEATURE_TEMPLATES', $this->each($node->getFeatureTemplates(), $this->classificationGroupFeatureTemplate(...)));
    }

    private function classificationGroupFeatureTemplate(ClassificationGroupFeatureTemplate $node): Element
    {
        return $this->element('CLASSIFICATION_GROUP_FEATURE_TEMPLATE', [
            $this->text('FT_IDREF', $node->getIdRef()),
            $this->plain('FT_MANDATORY', $node->isMandatory()),
            $this->text('FT_DATATYPE', $node->getDataType()),
            $this->text('FT_UNIT', $node->getUnit()),
            $this->plain('FT_ORDER', $node->getOrder()),
            $this->one($node->getFeatureAllowedValues(), $this->featureAllowedValues(...)),
        ]);
    }

    private function featureAllowedValues(FeatureAllowedValues $node): Element
    {
        return $this->element('FT_ALLOWED_VALUES', $this->each($node->getAllowedValues(), $this->allowedValueIdRef(...)));
    }

    private function allowedValueIdRef(AllowedValueIdRef $node): Element
    {
        return $this->text('ALLOWED_VALUE_IDREF', $node->getValue(), ['order' => $this->format($node->getOrder())]);
    }

    /**
     * An element with other elements. Null stands for something that the node does not have.
     *
     * @param list<null|Element> $children
     * @param array<string, null|string> $attributes
     */
    private function element(string $name, array $children, array $attributes = []): Element
    {
        return new Element($name, $this->withoutNull($attributes), array_values($this->withoutNull($children)));
    }

    /**
     * An element that is not there without its children.
     *
     * @param list<Element> $children
     */
    private function wrap(string $name, array $children): ?Element
    {
        return [] === $children ? null : new Element($name, [], $children);
    }

    /**
     * An element with a text, in a CDATA section.
     *
     * @param array<string, null|string> $attributes
     *
     * @return ($text is null ? null : Element)
     */
    private function text(string $name, ?string $text, array $attributes = []): ?Element
    {
        return null === $text ? null : $this->valueOf($name, $text, $attributes);
    }

    /**
     * The same for a node of its own, which is there without a text as well.
     *
     * @param array<string, null|string> $attributes
     */
    private function valueOf(string $name, ?string $text, array $attributes): Element
    {
        return new Element($name, $this->withoutNull($attributes), $text, true);
    }

    /**
     * An element with a number or a yes or no, which needs no CDATA section.
     */
    private function plain(string $name, null|bool|float|int $value): ?Element
    {
        return null === $value ? null : new Element($name, [], $this->format($value));
    }

    /**
     * @template T of NodeInterface
     *
     * @param null|T $node
     * @param callable(T): Element $map
     */
    private function one(?NodeInterface $node, callable $map): ?Element
    {
        return $node instanceof NodeInterface ? $map($node) : null;
    }

    /**
     * @template T of NodeInterface
     *
     * @param null|array<T> $nodes
     * @param callable(T): Element $map
     *
     * @return list<Element>
     */
    private function each(?array $nodes, callable $map): array
    {
        return array_map($map, array_values($nodes ?? []));
    }

    /**
     * @template K of array-key
     * @template V
     *
     * @param array<K, null|V> $values
     *
     * @return array<K, V>
     */
    private function withoutNull(array $values): array
    {
        return array_filter($values, static fn (mixed $value): bool => null !== $value);
    }

    /**
     * @return ($value is null ? null : string)
     */
    private function format(null|bool|float|int $value): ?string
    {
        return match (true) {
            null === $value => null,
            \is_bool($value) => $value ? 'true' : 'false',
            \is_float($value) => $this->decimal($value),
            default => (string) $value,
        };
    }

    /**
     * As many digits as PHP shows, but at least one after the point and never an exponent.
     */
    private function decimal(float $value): string
    {
        if (!is_finite($value)) {
            throw new InvalidNumberException('The number ' . var_export($value, true) . ' cannot be written into a catalog.');
        }

        $text = (string) $value;

        if (str_contains($text, 'E')) {
            $decimals = max(1, 13 - (int) floor(log10(abs($value))));

            return (string) preg_replace('/(\.\d+?)0+$/', '$1', number_format($value, $decimals, '.', ''));
        }

        return str_contains($text, '.') ? $text : number_format($value, 1, '.', '');
    }
}
