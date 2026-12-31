# Changelog

This project follows [Semantic Versioning](https://semver.org/).

## 3.0.0 - 2026-12-31

Read the [notes on the upgrade](README.md#upgrade). There is no version 2.

### Added

- `DocumentBuilder::validate()` lists where a document differs from BMEcat 1.2, `assertValid()` throws an exception.
- `CatalogWriter` writes catalogs article by article, with the same memory for any number of them.
- Runnable examples in the directory `examples`.
- `Document::setUpdateProducts()` and `setUpdatePrices()` for the transactions `T_UPDATE_PRODUCTS` and `T_UPDATE_PRICES`.
- `OutputFormat::Version1` keeps the output of 1.x.
- Enums for the values that the standard lists, in the namespace `TemplateProvider\BMEcat\Type`. Strings still work.
- Variants of a feature (`ArticleFeature::setVariantList()`), prices for a limited time or territory
  (`setPriceDetails()`), the type of a supplier number, `DateTime::setDateTime()`, and the missing methods of
  `ClassificationSystem`, `ClassificationGroup`, `Unit` and `AllowedValueIdRef`.
- PHP 8.5.

### Changed

- The XML is written with XMLWriter of PHP. The library needs no other package any more, and it is faster.
- The output follows BMEcat 1.2: the order and names of its elements, no empty optional elements, whole numbers without
  `.0`, no hint to the schema of XHTML. `DocumentBuilder::setFormat(OutputFormat::Version1)` keeps the old form.
- A document has only one transaction. Setting another one removes the first.
- The license is MIT, before it was LGPL-3.0-or-later. The notices of the two libraries it started from are now included.

### Deprecated

- `ArticleFeature::setVariants()`, `UpdateProducts::getType()` and `setType()`, `UpdatePrices::getType()` and `setType()`.

### Removed

- PHP 8.2 and older.
- The dependencies on `jms/serializer` and `symfony/expression-language`, and with them the arguments of
  `DocumentBuilder::__construct()` and `create()`, `getSerializer()` and `getContext()`.
- Null values as `xsi:nil="true"`. Complete documents with them could not be read.
- Elements of your own through attributes of the serializer on a class that extends a node.

### Fixed

In both output formats:

- Control characters in texts and invalid UTF-8 made the whole file unreadable, a null byte cut off the text after it.
- Very small and very large numbers were written with an exponent, such as `1.0E-5`. `NAN` and `INF` are refused now.
- `TERRITORY`, `AGREEMENT`, `FEATURE_GROUP` and `FEATURE_TEMPLATE` contained elements named `entry`.
- `PRICE_FLAG` had an attribute `price_type` instead of `type`.
- The dates of agreements and price details had the type `generation_date`, the address of the supplier the type `buyer`.
- A feature with a text as variants was written without its variants and its value.
- `AllowedValues`, `ClassificationGroup`, `ClassificationGroups`, `ClassificationGroupSynonyms`, all lists of feature
  templates, `ClassificationSystemLevelNames`, `FeatureAllowedValues`, `Units`, `UpdatePrices` and `UpdateProducts` threw
  an exception when they were written.
- `DocumentBuilder::toString()` threw an exception when it was called a second time.
- `Header::getAgreements()` threw an error when there were none.
- `NodeBuilder::fromArray()` threw an error for `null` in place of a node and for a list in place of keys.

In the standard format:

- `SUPPLIER_AID` was the last element of an article since 1.2.0. It is the first again.
- `LANGUAGE`, `BUYER`, `AGREEMENT` and `CATALOG_GROUP_SYSTEM` stood in the wrong place.
- `CATALOG_SYSTEM_NAME` and `CATALOG_SYSTEM_DESCRIPTION` do not exist in BMEcat. They are now `GROUP_SYSTEM_NAME` and
  `GROUP_SYSTEM_DESCRIPTION`.

## 1.2.0 - 2024-10-25

- Attributes instead of annotations.

## 1.1.0 - 2022-08-30

- PHP 8.

## 1.0.0 - 2021-08-20

- First release.
