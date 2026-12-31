<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Tests;

use TemplateProvider\BMEcat\Node\Agreement;
use TemplateProvider\BMEcat\Node\AllowedValue;
use TemplateProvider\BMEcat\Node\AllowedValueIdRef;
use TemplateProvider\BMEcat\Node\ArticleFeature;
use TemplateProvider\BMEcat\Node\ArticleFeatures;
use TemplateProvider\BMEcat\Node\ArticlePrice;
use TemplateProvider\BMEcat\Node\ArticlePriceDetail;
use TemplateProvider\BMEcat\Node\ArticleReference;
use TemplateProvider\BMEcat\Node\ArticleStatus;
use TemplateProvider\BMEcat\Node\ArticleToCatalogGroupMap;
use TemplateProvider\BMEcat\Node\BuyerAid;
use TemplateProvider\BMEcat\Node\CatalogGroupSystem;
use TemplateProvider\BMEcat\Node\CatalogStructure;
use TemplateProvider\BMEcat\Node\ClassificationGroup;
use TemplateProvider\BMEcat\Node\ClassificationGroupFeatureTemplate;
use TemplateProvider\BMEcat\Node\ClassificationSystem;
use TemplateProvider\BMEcat\Node\ClassificationSystemFeatureTemplate;
use TemplateProvider\BMEcat\Node\ClassificationSystemLevelName;
use TemplateProvider\BMEcat\Node\Document;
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
use TemplateProvider\BMEcat\Node\SpecialTreatmentClass;
use TemplateProvider\BMEcat\Node\Synonym;
use TemplateProvider\BMEcat\Node\Territory;
use TemplateProvider\BMEcat\Node\Unit;
use TemplateProvider\BMEcat\Node\UpdatePrices;
use TemplateProvider\BMEcat\Node\UpdatePricesArticle;
use TemplateProvider\BMEcat\Node\UpdateProducts;
use TemplateProvider\BMEcat\Node\UpdateProductsArticle;
use TemplateProvider\BMEcat\Node\Variant;
use TemplateProvider\BMEcat\Node\Variants;
use TemplateProvider\BMEcat\NodeBuilder;
use TemplateProvider\BMEcat\Type\ArticleStatusType;
use TemplateProvider\BMEcat\Type\FeatureTemplateType;
use TemplateProvider\BMEcat\Type\GroupType;
use TemplateProvider\BMEcat\Type\MimePurpose;
use TemplateProvider\BMEcat\Type\PartnerIdType;
use TemplateProvider\BMEcat\Type\PriceFlagType;
use TemplateProvider\BMEcat\Type\PriceType;
use TemplateProvider\BMEcat\Type\ReferenceType;
use TemplateProvider\BMEcat\Type\UpdateMode;

/**
 * Valid documents that together use every element this library knows.
 */
final class Documents
{
    public static function newCatalog(): Document
    {
        $catalog = new NewCatalog();
        $catalog->setFeaturesSystems([self::node(FeatureSystem::class, [
            'feature_system_name' => 'Example features',
            'feature_system_description' => 'Features of screws',
            'feature_group' => [self::node(FeatureGroup::class, [
                'feature_group_id' => 'F1',
                'feature_group_name' => 'Screws',
                'feature_group_description' => 'All screws',
                'feature_templates' => [
                    self::node(FeatureTemplate::class, ['type' => FeatureTemplateType::Defaults, 'name' => 'Length', 'unit' => 'MMT', 'order' => 1]),
                    self::node(FeatureTemplate::class, ['type' => FeatureTemplateType::FreeEntry, 'name' => 'Colour']),
                ],
            ])],
        ])]);
        $catalog->setClassificationSystems([self::classificationSystem()]);
        $catalog->setCatalogGroupSystems([self::node(CatalogGroupSystem::class, [
            'group_system_id' => 'G1',
            'catalog_system_name' => 'Example groups',
            'catalog_system_description' => 'The groups of the example',
            'catalog_structures' => [
                self::node(CatalogStructure::class, ['type' => GroupType::Root, 'group_id' => '1', 'group_name' => 'Catalog', 'parent_id' => '0']),
                self::node(CatalogStructure::class, [
                    'type' => GroupType::Leaf,
                    'group_id' => '2',
                    'group_name' => 'Screws',
                    'group_description' => 'Screws of all kinds',
                    'parent_id' => '1',
                    'group_order' => '1',
                    'mimes' => [self::node(Mime::class, ['type' => 'image/jpeg', 'source' => 'screws.jpg'])],
                    'keywords' => [self::node(Keyword::class, ['value' => 'screw'])],
                ]),
            ],
        ])]);
        $article = new NewCatalogArticle('SCREW-8');
        self::describe($article);
        $catalog->addArticle($article);

        $second = new NewCatalogArticle('SCREW-6');
        self::describe($second);
        $catalog->addArticle($second);

        $catalog->setArticleToCatalogGroups([
            self::node(ArticleToCatalogGroupMap::class, ['art_id' => 'SCREW-8', 'catalog_group_id' => '2', 'article_to_catalog_group_map_order' => '1']),
            self::node(ArticleToCatalogGroupMap::class, ['art_id' => 'SCREW-6', 'catalog_group_id' => '2']),
        ]);

        $document = self::document();
        $document->setNewCatalog($catalog);

        return $document;
    }

    public static function updateProducts(): Document
    {
        $changed = new UpdateProductsArticle();
        $changed->setId('SCREW-8');
        self::describe($changed);

        $deleted = new UpdateProductsArticle();
        $deleted->setId('SCREW-6');
        $deleted->setMode(UpdateMode::Delete);
        self::describe($deleted);

        $update = new UpdateProducts();
        $update->setPreviousVersion(1);
        $update->addArticle($changed);
        $update->addArticle($deleted);
        $update->setArticleToCatalogGroups([
            self::node(ArticleToCatalogGroupMap::class, ['mode' => UpdateMode::Delete, 'art_id' => 'SCREW-6', 'catalog_group_id' => '2']),
        ]);

        $document = self::document();
        $document->setUpdateProducts($update);

        return $document;
    }

    public static function updatePrices(): Document
    {
        $article = new UpdatePricesArticle();
        $article->setId('SCREW-8');
        $article->addPrice(self::node(ArticlePrice::class, ['type' => PriceType::NetList, 'price' => 12.5]));
        $article->addPriceDetail(self::limitedPrice());

        $update = new UpdatePrices();
        $update->setPreviousVersion(2);
        $update->addArticle($article);

        $document = self::document();
        $document->setUpdatePrices($update);

        return $document;
    }

    /**
     * @template T of NodeInterface
     *
     * @param class-string<T> $class
     * @param array<string, mixed> $data
     *
     * @return T
     */
    public static function node(string $class, array $data): NodeInterface
    {
        return NodeBuilder::fromArray($data, new $class());
    }

    private static function document(): Document
    {
        $address = [
            'name' => 'Example Ltd.', 'name2' => 'Sales', 'name3' => 'Europe', 'contact' => 'Jane Doe', 'street' => 'Example Street 1',
            'zip' => '12345', 'boxno' => '99', 'zipbox' => '12344', 'city' => 'Example City', 'state' => 'Hesse', 'country' => 'Germany',
            'phone' => '+49 1', 'fax' => '+49 2', 'email' => 'jane@supplier.example', 'url' => 'https://supplier.example', 'address_remarks' => 'Ring twice',
        ];
        $header = NodeBuilder::fromArray([
            'generator_info' => 'Example 1.0',
            'catalog' => [
                'language' => 'eng',
                'id' => 'EXAMPLE',
                'version' => '001.002',
                'name' => 'Example catalog',
                'date_time' => ['date' => '2024-02-29', 'time' => '23:59:59', 'timezone' => '+01:00'],
                'territories' => [self::node(Territory::class, ['value' => 'DE']), self::node(Territory::class, ['value' => 'AT'])],
                'currency' => 'EUR',
                'mime_root' => 'https://supplier.example/media/',
                'price_flag' => ['type' => PriceFlagType::IncludesFreight, 'value' => true],
            ],
            'buyer' => ['id' => ['type' => PartnerIdType::Duns, 'value' => '123456789'], 'name' => 'Buyer Inc.', 'address' => ['city' => 'Buyer City']],
            'agreements' => [self::node(Agreement::class, [
                'id' => 'A-1', 'date_time_start' => ['date' => '2024-01-01'], 'date_time_end' => ['date' => '2024-12-31'],
            ])],
            'supplier' => [
                'name' => 'Example Ltd.',
                'address' => $address,
                'mimes' => [self::node(Mime::class, ['type' => 'image/gif', 'source' => 'logo.gif', 'purpose' => MimePurpose::Logo])],
            ],
        ], new Header());
        $header->getSupplier()->setId('S-1', PartnerIdType::BuyerSpecific);

        $document = new Document();
        $document->setHeader($header);

        return $document;
    }

    private static function classificationSystem(): ClassificationSystem
    {
        return NodeBuilder::fromArray([
            'name' => 'Example classes',
            'full_name' => 'The classes of the example',
            'version' => '1.0',
            'description' => 'Two levels',
            'levels' => 2,
            'level_names' => ['level_name' => [self::node(ClassificationSystemLevelName::class, ['level' => 1, 'value' => 'Segment'])]],
            'allowed_values' => ['allowed_values' => [self::node(AllowedValue::class, ['id' => 'V1', 'name' => 'Steel', 'description' => 'Any steel'])]],
            'units' => ['units' => [self::node(Unit::class, ['system' => 'SI', 'id' => 'U1', 'name' => 'mm', 'description' => 'Millimetre'])]],
            'classification_system_feature_templates' => ['feature_templates' => [
                self::node(ClassificationSystemFeatureTemplate::class, ['id' => 'T1', 'name' => 'Material', 'description' => 'What it is made of']),
            ]],
            'classification_groups' => ['classification_groups' => [
                self::node(ClassificationGroup::class, ['type' => GroupType::Node, 'level' => 1, 'id' => 'C1', 'name' => 'Fasteners']),
                self::node(ClassificationGroup::class, [
                    'type' => GroupType::Leaf,
                    'id' => 'C2',
                    'name' => 'Screws',
                    'description' => 'With a thread',
                    'classification_groups_synonyms' => ['synonyms' => [self::node(Synonym::class, ['value' => 'Bolts'])]],
                    'classification_groups_feature_templates' => ['feature_templates' => [
                        self::node(ClassificationGroupFeatureTemplate::class, [
                            'id_ref' => 'T1',
                            'mandatory' => true,
                            'data_type' => 'string',
                            'unit' => 'U1',
                            'order' => 1,
                            'feature_allowed_values' => ['allowed_values' => [self::node(AllowedValueIdRef::class, ['order' => 1, 'value' => 'V1'])]],
                        ]),
                    ]],
                    'parent_id' => 'C1',
                ]),
            ]],
        ], new ClassificationSystem());
    }

    private static function describe(NewCatalogArticle|UpdateProductsArticle $article): void
    {
        $variants = NodeBuilder::fromArray(['article_order' => 1, 'variants' => [
            self::node(Variant::class, ['value' => 'M6', 'supplier_aid_supplement' => '-6']),
            self::node(Variant::class, ['value' => 'M8', 'supplier_aid_supplement' => '-8']),
        ]], new Variants());

        NodeBuilder::fromArray([
            'detail' => [
                'description_short' => 'Screw & washer',
                'description_long' => '<p>Strong</p>',
                'ean' => '4006381333931',
                'supplier_alt_aid' => 'ALT',
                'buyer_aids' => [self::node(BuyerAid::class, ['type' => 'main', 'value' => 'B-1'])],
                'manufacturer_aid' => 'M-1',
                'manufacturer_name' => 'Example Works',
                'manufacturer_type_description' => 'Type 1',
                'erp_group_buyer' => 'EB',
                'erp_group_supplier' => 'ES',
                'delivery_time' => 4,
                'special_treatment_classes' => [self::node(SpecialTreatmentClass::class, ['type' => 'GHS', 'value' => 'GHS07'])],
                'keywords' => [self::node(Keyword::class, ['value' => 'screw'])],
                'remarks' => 'None',
                'segment' => 'Tools',
                'article_order' => 1,
                'article_status' => [self::node(ArticleStatus::class, ['type' => ArticleStatusType::NewArticle, 'value' => 'New this year'])],
            ],
            'features' => [
                self::node(ArticleFeatures::class, [
                    'reference_feature_system_name' => 'Example classes',
                    'reference_feature_group_id' => 'C2',
                    'features' => [
                        self::node(ArticleFeature::class, [
                            'name' => 'Material', 'value' => [self::node(FeatureValue::class, ['value' => 'Steel']), self::node(FeatureValue::class, ['value' => 'Zinc'])],
                            'unit' => 'C62', 'order' => '1', 'description' => 'What it is made of', 'value_details' => 'Coated',
                        ]),
                        self::node(ArticleFeature::class, ['name' => 'Size', 'variant_list' => $variants]),
                    ],
                ]),
            ],
            'order_details' => [
                'order_unit' => 'PK', 'content_unit' => 'C62', 'no_cu_per_ou' => 100, 'price_quantity' => 1, 'quantity_min' => 5, 'quantity_interval' => 5,
            ],
            'prices' => [self::node(ArticlePrice::class, [
                'type' => PriceType::NetCustomer, 'price' => 0.00001, 'currency' => 'EUR', 'tax' => 0.19, 'price_factor' => 0.5, 'lower_bound' => 5,
                'territories' => [self::node(Territory::class, ['value' => 'DE'])],
            ])],
            'price_details' => [self::limitedPrice()],
            'mimes' => [self::node(Mime::class, [
                'type' => 'image/jpeg', 'source' => 'screw.jpg', 'description' => 'A screw', 'alternate_description' => 'Screw', 'purpose' => MimePurpose::Normal, 'order' => '1',
            ])],
            'article_references' => [self::node(ArticleReference::class, [
                'type' => ReferenceType::Accessories, 'quantity' => 2, 'art_id_to' => 'SCREW-6', 'catalog_id' => 'EXAMPLE', 'catalog_version' => '001.001',
            ])],
        ], $article);
    }

    private static function limitedPrice(): ArticlePriceDetail
    {
        return NodeBuilder::fromArray([
            'date_time_start' => ['date' => '2024-06-01'],
            'date_time_end' => ['date' => '2024-06-30'],
            'daily_price' => false,
            'prices' => [self::node(ArticlePrice::class, ['type' => 'udp_summer', 'price' => 10])],
        ], new ArticlePriceDetail());
    }
}
