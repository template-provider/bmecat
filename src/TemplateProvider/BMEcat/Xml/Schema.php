<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Xml;

/**
 * What BMEcat 1.2 allows, taken from its DTD (rev. A, 2003-05-09), its XML schema (2003-01-10) and its specification.
 *
 * @internal
 */
final readonly class Schema
{
    /** Only one of these elements may occur; "true" if one is required */
    public const array ALTERNATIVES = [
        'ARTICLE_FEATURES' => [['REFERENCE_FEATURE_GROUP_ID', 'REFERENCE_FEATURE_GROUP_NAME'], false],
        'BMECAT' => [['T_NEW_CATALOG', 'T_UPDATE_PRODUCTS', 'T_UPDATE_PRICES'], true],
        'FEATURE' => [['VARIANTS', 'FVALUE'], true],
    ];

    /** Types of texts and attributes */
    public const array PATTERNS = [
        'boolean' => '/^(?:true|false)$/iD',
        'country' => '/^[A-Z]{2}(?:-[A-Z0-9]{1,3})?$/D',
        'currency' => '/^[A-Z]{3}$/D',
        'date' => '/^\d{4}-(?:0[1-9]|1[0-2])-(?:0[1-9]|[12]\d|3[01])$/D',
        'integer' => '/^[+-]?\d+$/D',
        'language' => '/^[a-z]{3}$/D',
        'number' => '/^[+-]?(?:\d+(?:\.\d*)?|\.\d+)$/D',
        'time' => '/^(?:[01]\d|2[0-3]):[0-5]\d(?::[0-5]\d(?:\.\d+)?)?$/D',
        'timezone' => '/^(?:[+-](?:[01]\d|2[0-3]):[0-5]\d|Z)$/D',
        'unit' => '/^[A-Z0-9]{1,3}$/D',
    ];

    /** Attributes that 1.x wrote: BMEcat does not know them, and they named the schema of XHTML */
    public const array HINTS = ['xmlns:xsi' => true, 'xsi:noNamespaceSchemaLocation' => true];

    /** Names in 1.x that BMEcat does not know */
    public const array RENAMED = [
        'CATALOG_SYSTEM_DESCRIPTION' => 'GROUP_SYSTEM_DESCRIPTION',
        'CATALOG_SYSTEM_NAME' => 'GROUP_SYSTEM_NAME',
    ];

    /**
     * The elements in an element, in the order they must have, and how often: once, "?" at most once, "+" at least once,
     * "*" any number. Where a transaction differs, its name comes first.
     *
     * @var array<string, array<string, '*'|'+'|'1'|'?'>>
     */
    public const array CHILDREN = [
        'ADDRESS' => ['NAME' => '?', 'NAME2' => '?', 'NAME3' => '?', 'CONTACT' => '?', 'STREET' => '?', 'ZIP' => '?', 'BOXNO' => '?', 'ZIPBOX' => '?', 'CITY' => '?', 'STATE' => '?', 'COUNTRY' => '?', 'PHONE' => '?', 'FAX' => '?', 'EMAIL' => '?', 'PUBLIC_KEY' => '*', 'URL' => '?', 'ADDRESS_REMARKS' => '?'],
        'AGREEMENT' => ['AGREEMENT_ID' => '1', 'DATETIME' => '*'],
        'ALLOWED_VALUE' => ['ALLOWED_VALUE_ID' => '1', 'ALLOWED_VALUE_NAME' => '1', 'ALLOWED_VALUE_DESCR' => '?'],
        'ALLOWED_VALUES' => ['ALLOWED_VALUE' => '+'],
        'ARTICLE' => ['SUPPLIER_AID' => '1', 'ARTICLE_DETAILS' => '1', 'ARTICLE_FEATURES' => '*', 'ARTICLE_ORDER_DETAILS' => '1', 'ARTICLE_PRICE_DETAILS' => '+', 'MIME_INFO' => '?', 'USER_DEFINED_EXTENSIONS' => '?', 'ARTICLE_REFERENCE' => '*'],
        'ARTICLE_DETAILS' => ['DESCRIPTION_SHORT' => '1', 'DESCRIPTION_LONG' => '?', 'EAN' => '?', 'SUPPLIER_ALT_AID' => '?', 'BUYER_AID' => '*', 'MANUFACTURER_AID' => '?', 'MANUFACTURER_NAME' => '?', 'MANUFACTURER_TYPE_DESCR' => '?', 'ERP_GROUP_BUYER' => '?', 'ERP_GROUP_SUPPLIER' => '?', 'DELIVERY_TIME' => '?', 'SPECIAL_TREATMENT_CLASS' => '*', 'KEYWORD' => '*', 'REMARKS' => '?', 'SEGMENT' => '?', 'ARTICLE_ORDER' => '?', 'ARTICLE_STATUS' => '*'],
        'ARTICLE_FEATURES' => ['REFERENCE_FEATURE_SYSTEM_NAME' => '?', 'REFERENCE_FEATURE_GROUP_ID' => '?', 'REFERENCE_FEATURE_GROUP_NAME' => '?', 'FEATURE' => '*'],
        'ARTICLE_ORDER_DETAILS' => ['ORDER_UNIT' => '1', 'CONTENT_UNIT' => '?', 'NO_CU_PER_OU' => '?', 'PRICE_QUANTITY' => '?', 'QUANTITY_MIN' => '?', 'QUANTITY_INTERVAL' => '?'],
        'ARTICLE_PRICE' => ['PRICE_AMOUNT' => '1', 'PRICE_CURRENCY' => '?', 'TAX' => '?', 'PRICE_FACTOR' => '?', 'LOWER_BOUND' => '?', 'TERRITORY' => '*'],
        'ARTICLE_PRICE_DETAILS' => ['DATETIME' => '*', 'DAILY_PRICE' => '?', 'ARTICLE_PRICE' => '+'],
        'ARTICLE_REFERENCE' => ['ART_ID_TO' => '1', 'CATALOG_ID' => '?', 'CATALOG_VERSION' => '?'],
        'ARTICLE_TO_CATALOGGROUP_MAP' => ['ART_ID' => '1', 'CATALOG_GROUP_ID' => '1', 'ARTICLE_TO_CATALOGGROUP_MAP_ORDER' => '?'],
        'BMECAT' => ['HEADER' => '1', 'T_NEW_CATALOG' => '?', 'T_UPDATE_PRODUCTS' => '?', 'T_UPDATE_PRICES' => '?'],
        'BUYER' => ['BUYER_ID' => '?', 'BUYER_NAME' => '1', 'ADDRESS' => '?'],
        'CATALOG' => ['LANGUAGE' => '1', 'CATALOG_ID' => '1', 'CATALOG_VERSION' => '1', 'CATALOG_NAME' => '?', 'DATETIME' => '?', 'TERRITORY' => '*', 'CURRENCY' => '?', 'MIME_ROOT' => '?', 'PRICE_FLAG' => '*'],
        'CATALOG_GROUP_SYSTEM' => ['GROUP_SYSTEM_ID' => '?', 'GROUP_SYSTEM_NAME' => '?', 'CATALOG_STRUCTURE' => '+', 'GROUP_SYSTEM_DESCRIPTION' => '?'],
        'CATALOG_STRUCTURE' => ['GROUP_ID' => '1', 'GROUP_NAME' => '1', 'GROUP_DESCRIPTION' => '?', 'PARENT_ID' => '1', 'GROUP_ORDER' => '?', 'MIME_INFO' => '?', 'USER_DEFINED_EXTENSIONS' => '?', 'KEYWORD' => '*'],
        'CLASSIFICATION_GROUP' => ['CLASSIFICATION_GROUP_ID' => '1', 'CLASSIFICATION_GROUP_NAME' => '1', 'CLASSIFICATION_GROUP_DESCR' => '?', 'CLASSIFICATION_GROUP_SYNONYMS' => '?', 'CLASSIFICATION_GROUP_FEATURE_TEMPLATES' => '?', 'CLASSIFICATION_GROUP_PARENT_ID' => '?'],
        'CLASSIFICATION_GROUPS' => ['CLASSIFICATION_GROUP' => '+'],
        'CLASSIFICATION_GROUP_FEATURE_TEMPLATE' => ['FT_IDREF' => '1', 'FT_MANDATORY' => '1', 'FT_DATATYPE' => '1', 'FT_UNIT' => '?', 'FT_ORDER' => '?', 'FT_ALLOWED_VALUES' => '?'],
        'CLASSIFICATION_GROUP_FEATURE_TEMPLATES' => ['CLASSIFICATION_GROUP_FEATURE_TEMPLATE' => '+'],
        'CLASSIFICATION_GROUP_SYNONYMS' => ['SYNONYM' => '+'],
        'CLASSIFICATION_SYSTEM' => ['CLASSIFICATION_SYSTEM_NAME' => '1', 'CLASSIFICATION_SYSTEM_FULLNAME' => '?', 'CLASSIFICATION_SYSTEM_VERSION' => '?', 'CLASSIFICATION_SYSTEM_DESCR' => '?', 'CLASSIFICATION_SYSTEM_LEVELS' => '?', 'CLASSIFICATION_SYSTEM_LEVEL_NAMES' => '?', 'ALLOWED_VALUES' => '?', 'UNITS' => '?', 'CLASSIFICATION_SYSTEM_FEATURE_TEMPLATES' => '?', 'CLASSIFICATION_GROUPS' => '1'],
        'CLASSIFICATION_SYSTEM_FEATURE_TEMPLATE' => ['FT_ID' => '1', 'FT_NAME' => '1', 'FT_DESCR' => '?'],
        'CLASSIFICATION_SYSTEM_FEATURE_TEMPLATES' => ['CLASSIFICATION_SYSTEM_FEATURE_TEMPLATE' => '+'],
        'CLASSIFICATION_SYSTEM_LEVEL_NAMES' => ['CLASSIFICATION_SYSTEM_LEVEL_NAME' => '+'],
        'DATETIME' => ['DATE' => '1', 'TIME' => '?', 'TIMEZONE' => '?'],
        'FEATURE' => ['FNAME' => '1', 'VARIANTS' => '?', 'FVALUE' => '*', 'FUNIT' => '?', 'FORDER' => '?', 'FDESCR' => '?', 'FVALUE_DETAILS' => '?'],
        'FEATURE_GROUP' => ['FEATURE_GROUP_ID' => '1', 'FEATURE_GROUP_NAME' => '1', 'FEATURE_TEMPLATE' => '*', 'FEATURE_GROUP_DESCR' => '?'],
        'FEATURE_SYSTEM' => ['FEATURE_SYSTEM_NAME' => '1', 'FEATURE_SYSTEM_DESCR' => '?', 'FEATURE_GROUP' => '+'],
        'FEATURE_TEMPLATE' => ['FT_NAME' => '1', 'FT_UNIT' => '?', 'FT_ORDER' => '?'],
        'FT_ALLOWED_VALUES' => ['ALLOWED_VALUE_IDREF' => '+'],
        'HEADER' => ['GENERATOR_INFO' => '?', 'CATALOG' => '1', 'BUYER' => '?', 'AGREEMENT' => '*', 'SUPPLIER' => '1', 'USER_DEFINED_EXTENSIONS' => '?'],
        'MIME' => ['MIME_TYPE' => '?', 'MIME_SOURCE' => '1', 'MIME_DESCR' => '?', 'MIME_ALT' => '?', 'MIME_PURPOSE' => '?', 'MIME_ORDER' => '?'],
        'MIME_INFO' => ['MIME' => '+'],
        'SUPPLIER' => ['SUPPLIER_ID' => '*', 'SUPPLIER_NAME' => '1', 'ADDRESS' => '?', 'MIME_INFO' => '?'],
        'T_NEW_CATALOG' => ['FEATURE_SYSTEM' => '*', 'CLASSIFICATION_SYSTEM' => '*', 'CATALOG_GROUP_SYSTEM' => '?', 'ARTICLE' => '*', 'ARTICLE_TO_CATALOGGROUP_MAP' => '*'],
        'T_UPDATE_PRICES' => ['ARTICLE' => '+'],
        'T_UPDATE_PRICES/ARTICLE' => ['SUPPLIER_AID' => '1', 'ARTICLE_PRICE_DETAILS' => '+', 'USER_DEFINED_EXTENSIONS' => '?'],
        'T_UPDATE_PRODUCTS' => ['ARTICLE' => '+', 'ARTICLE_TO_CATALOGGROUP_MAP' => '*'],
        'T_UPDATE_PRODUCTS/ARTICLE' => ['SUPPLIER_AID' => '1', 'ARTICLE_DETAILS' => '1', 'ARTICLE_FEATURES' => '*', 'ARTICLE_ORDER_DETAILS' => '1', 'ARTICLE_PRICE_DETAILS' => '+', 'MIME_INFO' => '?', 'USER_DEFINED_EXTENSIONS' => '?', 'ARTICLE_REFERENCE' => '*'],
        'T_UPDATE_PRODUCTS/ARTICLE_TO_CATALOGGROUP_MAP' => ['ART_ID' => '1', 'CATALOG_GROUP_ID' => '1', 'ARTICLE_TO_CATALOGGROUP_MAP_ORDER' => '?'],
        'UNIT' => ['UNIT_ID' => '1', 'UNIT_NAME' => '?', 'UNIT_DESCR' => '?'],
        'UNITS' => ['UNIT' => '+'],
        'VARIANT' => ['FVALUE' => '1', 'SUPPLIER_AID_SUPPLEMENT' => '1'],
        'VARIANTS' => ['VARIANT' => '+', 'VORDER' => '1'],
    ];

    /**
     * What an element may contain: at most this many characters, one of these values, a pattern or a type.
     *
     * @var array<string, int|list<string>|string>
     */
    public const array TEXTS = [
        'ADDRESS_REMARKS' => 250,
        'AGREEMENT_ID' => 50,
        'ALLOWED_VALUE_DESCR' => 250,
        'ALLOWED_VALUE_ID' => 60,
        'ALLOWED_VALUE_IDREF' => 60,
        'ALLOWED_VALUE_NAME' => 60,
        'ARTICLE_ORDER' => 'integer',
        'ARTICLE_STATUS' => 250,
        'ARTICLE_TO_CATALOGGROUP_MAP_ORDER' => 'integer',
        'ART_ID' => 32,
        'ART_ID_TO' => 32,
        'BOXNO' => 20,
        'BUYER_AID' => 50,
        'BUYER_ID' => 50,
        'BUYER_NAME' => 50,
        'CATALOG_GROUP_ID' => 50,
        'CATALOG_ID' => 20,
        'CATALOG_NAME' => 100,
        'CATALOG_VERSION' => '/^[0-9]{1,3}\.[0-9]{1,3}$/D',
        'CITY' => 50,
        'CLASSIFICATION_GROUP_DESCR' => 250,
        'CLASSIFICATION_GROUP_ID' => 60,
        'CLASSIFICATION_GROUP_NAME' => 60,
        'CLASSIFICATION_GROUP_PARENT_ID' => 60,
        'CLASSIFICATION_SYSTEM_DESCR' => 250,
        'CLASSIFICATION_SYSTEM_FULLNAME' => 60,
        'CLASSIFICATION_SYSTEM_LEVELS' => 'integer',
        'CLASSIFICATION_SYSTEM_LEVEL_NAME' => 60,
        'CLASSIFICATION_SYSTEM_NAME' => 20,
        'CLASSIFICATION_SYSTEM_VERSION' => 20,
        'CONTACT' => 50,
        'CONTENT_UNIT' => 'unit',
        'COUNTRY' => 50,
        'CURRENCY' => 'currency',
        'DAILY_PRICE' => 'boolean',
        'DATE' => 'date',
        'DELIVERY_TIME' => 'number',
        'DESCRIPTION_LONG' => 64000,
        'DESCRIPTION_SHORT' => 80,
        'EAN' => 14,
        'EMAIL' => 100,
        'ERP_GROUP_BUYER' => 10,
        'ERP_GROUP_SUPPLIER' => 10,
        'FAX' => 30,
        'FDESCR' => 250,
        'FEATURE_GROUP_DESCR' => 250,
        'FEATURE_GROUP_ID' => 50,
        'FEATURE_GROUP_NAME' => 60,
        'FEATURE_SYSTEM_DESCR' => 250,
        'FEATURE_SYSTEM_NAME' => 50,
        'FNAME' => 60,
        'FORDER' => 'integer',
        'FT_DATATYPE' => 20,
        'FT_DESCR' => 250,
        'FT_ID' => 60,
        'FT_IDREF' => 60,
        'FT_MANDATORY' => 'boolean',
        'FT_NAME' => 60,
        'FT_ORDER' => 'integer',
        'FT_UNIT' => 60,
        'FUNIT' => 20,
        'FVALUE' => 60,
        'FVALUE_DETAILS' => 250,
        'GENERATOR_INFO' => 250,
        'GROUP_DESCRIPTION' => 250,
        'GROUP_ID' => 50,
        'GROUP_NAME' => 50,
        'GROUP_ORDER' => 'integer',
        'GROUP_SYSTEM_DESCRIPTION' => 250,
        'GROUP_SYSTEM_ID' => 50,
        'GROUP_SYSTEM_NAME' => 50,
        'KEYWORD' => 50,
        'LANGUAGE' => 'language',
        'LOWER_BOUND' => 'number',
        'MANUFACTURER_AID' => 50,
        'MANUFACTURER_NAME' => 50,
        'MANUFACTURER_TYPE_DESCR' => 50,
        'MIME_ALT' => 50,
        'MIME_DESCR' => 250,
        'MIME_ORDER' => 'integer',
        'MIME_PURPOSE' => ['thumbnail', 'normal', 'detail', 'data_sheet', 'logo', 'others'],
        'MIME_ROOT' => 100,
        'MIME_SOURCE' => 250,
        'MIME_TYPE' => 30,
        'NAME' => 50,
        'NAME2' => 50,
        'NAME3' => 50,
        'NO_CU_PER_OU' => 'number',
        'ORDER_UNIT' => 'unit',
        'PARENT_ID' => 50,
        'PHONE' => 30,
        'PRICE_AMOUNT' => 'number',
        'PRICE_CURRENCY' => 'currency',
        'PRICE_FACTOR' => 'number',
        'PRICE_FLAG' => 'boolean',
        'PRICE_QUANTITY' => 'number',
        'PUBLIC_KEY' => 64000,
        'QUANTITY_INTERVAL' => 'integer',
        'QUANTITY_MIN' => 'integer',
        'REFERENCE_FEATURE_GROUP_ID' => 60,
        'REFERENCE_FEATURE_GROUP_NAME' => 60,
        'REFERENCE_FEATURE_SYSTEM_NAME' => 50,
        'REMARKS' => 64000,
        'SEGMENT' => 100,
        'SPECIAL_TREATMENT_CLASS' => 20,
        'STATE' => 50,
        'STREET' => 50,
        'SUPPLIER_AID' => 32,
        'SUPPLIER_AID_SUPPLEMENT' => 31,
        'SUPPLIER_ALT_AID' => 50,
        'SUPPLIER_ID' => 50,
        'SUPPLIER_NAME' => 50,
        'SYNONYM' => 60,
        'TAX' => 'number',
        'TERRITORY' => 'country',
        'TIME' => 'time',
        'TIMEZONE' => 'timezone',
        'UNIT_DESCR' => 250,
        'UNIT_ID' => 60,
        'UNIT_NAME' => 60,
        'URL' => 100,
        'VORDER' => 'integer',
        'ZIP' => 20,
        'ZIPBOX' => 20,
    ];

    /**
     * Whether an attribute is required, and what it may contain. The parent comes first where it makes a difference.
     *
     * @var array<string, array<string, array{bool, int|list<string>|string}>>
     */
    public const array ATTRIBUTES = [
        'AGREEMENT/DATETIME' => ['type' => [true, ['agreement_start_date', 'agreement_end_date']]],
        'ALLOWED_VALUE_IDREF' => ['order' => [false, 'integer']],
        'ARTICLE' => ['mode' => [false, ['new']]],
        'ARTICLE_PRICE' => ['price_type' => [true, '/^(?:net_list|gros_list|net_customer|nrp|net_customer_exp|udp_\w{1,16})$/D']],
        'ARTICLE_PRICE_DETAILS/DATETIME' => ['type' => [true, ['valid_start_date', 'valid_end_date']]],
        'ARTICLE_REFERENCE' => ['type' => [true, ['sparepart', 'similar', 'followup', 'mandatory', 'select', 'others', 'accessories', 'diff_orderunit', 'consists_of']], 'quantity' => [false, 'integer']],
        'ARTICLE_STATUS' => ['type' => [true, ['bargain', 'new_article', 'old_article', 'new', 'used', 'refurbished', 'core_article', 'others']]],
        'BMECAT' => ['version' => [true, ['1.2']]],
        'BUYER_AID' => ['type' => [true, 50]],
        'BUYER_ID' => ['type' => [false, 50]],
        'BUYER/ADDRESS' => ['type' => [true, ['buyer']]],
        'CATALOG/DATETIME' => ['type' => [true, ['generation_date']]],
        'CATALOG_STRUCTURE' => ['type' => [true, ['root', 'node', 'leaf']]],
        'CLASSIFICATION_GROUP' => ['type' => [true, ['node', 'leaf']], 'level' => [false, 'integer']],
        'CLASSIFICATION_SYSTEM_LEVEL_NAME' => ['level' => [true, 'integer']],
        'FEATURE_TEMPLATE' => ['type' => [false, ['free_entry', 'defaults']]],
        'PRICE_FLAG' => ['type' => [true, ['incl_freight', 'incl_duty', 'incl_packing', 'incl_assurance']]],
        'PUBLIC_KEY' => ['type' => [true, 50]],
        'SPECIAL_TREATMENT_CLASS' => ['type' => [true, 50]],
        'SUPPLIER_ID' => ['type' => [true, 50]],
        'SUPPLIER/ADDRESS' => ['type' => [true, ['supplier']]],
        'T_NEW_CATALOG' => ['prev_version' => [false, 'integer']],
        'T_UPDATE_PRICES' => ['prev_version' => [true, 'integer']],
        'T_UPDATE_PRICES/ARTICLE' => ['mode' => [false, ['update']]],
        'T_UPDATE_PRODUCTS' => ['prev_version' => [true, 'integer']],
        'T_UPDATE_PRODUCTS/ARTICLE' => ['mode' => [true, ['new', 'update', 'delete']]],
        'T_UPDATE_PRODUCTS/ARTICLE_TO_CATALOGGROUP_MAP' => ['mode' => [true, ['new', 'delete']]],
        'UNIT' => ['system' => [false, 20]],
    ];

    public function standardName(string $element): string
    {
        return self::RENAMED[$element] ?? $element;
    }

    /**
     * @return null|array<string, '*'|'+'|'1'|'?'> null for an element with a text
     */
    public function children(string $element, string $parent): ?array
    {
        return self::CHILDREN[$parent . '/' . $element] ?? self::CHILDREN[$element] ?? null;
    }

    /**
     * @return array<string, array{bool, int|list<string>|string}>
     */
    public function attributes(string $element, string $parent): array
    {
        return self::ATTRIBUTES[$parent . '/' . $element] ?? self::ATTRIBUTES[$element] ?? [];
    }

    /**
     * @return int|list<string>|string see TEXTS
     */
    public function rule(string $element): array|int|string
    {
        return self::TEXTS[$element];
    }
}
