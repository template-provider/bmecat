# BMEcat for PHP

Builds product catalogs from PHP objects and writes them as XML in the format
[BMEcat 1.2](https://www.bme.de/services/bmecat/), which marketplaces and procurement systems read. It can check a
catalog against the rules of the standard, and it writes catalogs of any size with little memory.

## Installation

```bash
composer require template-provider/bmecat
```

Version 3.0 needs PHP 8.3, 8.4 or 8.5 with the extensions `mbstring` and `xmlwriter`. It needs no other package.

## Usage

The directory [examples](examples) has a runnable script for each of these, with [what it writes](examples/expected):

| Example | Shows |
|---|---|
| [small-catalog.php](examples/small-catalog.php) | a complete catalog with groups, features, prices and images |
| [large-catalog.php](examples/large-catalog.php) | any number of articles with little memory; invalid ones are left out |
| [price-update.php](examples/price-update.php) | new prices, also for a limited time (`T_UPDATE_PRICES`) |
| [product-update.php](examples/product-update.php) | new, changed and deleted articles (`T_UPDATE_PRODUCTS`) |
| [validation.php](examples/validation.php) | where a catalog differs from the standard |
| [version-1.php](examples/version-1.php) | the output of version 1.x |

Every element of BMEcat is a class in `TemplateProvider\BMEcat\Node` with setters. `NodeBuilder` fills them from an array:

```php
use TemplateProvider\BMEcat\DocumentBuilder;
use TemplateProvider\BMEcat\Node\ArticleFeature;
use TemplateProvider\BMEcat\Node\ArticleFeatures;
use TemplateProvider\BMEcat\Node\ArticlePrice;
use TemplateProvider\BMEcat\Node\Document;
use TemplateProvider\BMEcat\Node\FeatureValue;
use TemplateProvider\BMEcat\Node\Header;
use TemplateProvider\BMEcat\Node\NewCatalog;
use TemplateProvider\BMEcat\Node\NewCatalogArticle;
use TemplateProvider\BMEcat\NodeBuilder;
use TemplateProvider\BMEcat\Type\PriceType;

$header = NodeBuilder::fromArray([
    'catalog' => ['language' => 'eng', 'id' => 'SCREWS', 'version' => '1.0', 'name' => 'Screws 2027'],
    'buyer' => ['name' => 'Buyer Inc.'],
    'supplier' => ['name' => 'Example Ltd.'],
], new Header());

$value = new FeatureValue();
$value->setValue('Steel');

$article = NodeBuilder::fromArray([
    'detail' => ['description_short' => 'Hexagon screw M8', 'ean' => '4006381333931', 'delivery_time' => 4],
    'features' => [NodeBuilder::fromArray([
        'features' => [NodeBuilder::fromArray(['name' => 'Material', 'value' => [$value]], new ArticleFeature())],
    ], new ArticleFeatures())],
    'order_details' => ['order_unit' => 'C62'],
    'prices' => [NodeBuilder::fromArray(['type' => PriceType::NetList, 'price' => 0.35, 'currency' => 'EUR'], new ArticlePrice())],
], new NewCatalogArticle('SCREW-8'));

$catalog = new NewCatalog();
$catalog->addArticle($article);

$document = new Document();
$document->setHeader($header);
$document->setNewCatalog($catalog);

$builder = DocumentBuilder::create()->setDocument($document);
echo $builder->toString();
```

This prints:

```xml
<?xml version="1.0" encoding="UTF-8"?>
<BMECAT xmlns="http://www.bmecat.org/bmecat/1.2/bmecat_new_catalog" version="1.2">
  <HEADER>
    <CATALOG>
      <LANGUAGE><![CDATA[eng]]></LANGUAGE>
      <CATALOG_ID><![CDATA[SCREWS]]></CATALOG_ID>
      <CATALOG_VERSION><![CDATA[1.0]]></CATALOG_VERSION>
      <CATALOG_NAME><![CDATA[Screws 2027]]></CATALOG_NAME>
    </CATALOG>
    <BUYER>
      <BUYER_NAME><![CDATA[Buyer Inc.]]></BUYER_NAME>
    </BUYER>
    <SUPPLIER>
      <SUPPLIER_NAME><![CDATA[Example Ltd.]]></SUPPLIER_NAME>
    </SUPPLIER>
  </HEADER>
  <T_NEW_CATALOG>
    <ARTICLE>
      <SUPPLIER_AID><![CDATA[SCREW-8]]></SUPPLIER_AID>
      <ARTICLE_DETAILS>
        <DESCRIPTION_SHORT><![CDATA[Hexagon screw M8]]></DESCRIPTION_SHORT>
        <EAN><![CDATA[4006381333931]]></EAN>
        <DELIVERY_TIME>4</DELIVERY_TIME>
      </ARTICLE_DETAILS>
      <ARTICLE_FEATURES>
        <FEATURE>
          <FNAME><![CDATA[Material]]></FNAME>
          <FVALUE><![CDATA[Steel]]></FVALUE>
        </FEATURE>
      </ARTICLE_FEATURES>
      <ARTICLE_ORDER_DETAILS>
        <ORDER_UNIT><![CDATA[C62]]></ORDER_UNIT>
      </ARTICLE_ORDER_DETAILS>
      <ARTICLE_PRICE_DETAILS>
        <ARTICLE_PRICE price_type="net_list">
          <PRICE_AMOUNT>0.35</PRICE_AMOUNT>
          <PRICE_CURRENCY><![CDATA[EUR]]></PRICE_CURRENCY>
        </ARTICLE_PRICE>
      </ARTICLE_PRICE_DETAILS>
    </ARTICLE>
  </T_NEW_CATALOG>
</BMECAT>
```

`setUpdateProducts()` and `setUpdatePrices()` take the place of `setNewCatalog()` for the other two transactions of
BMEcat, `T_UPDATE_PRODUCTS` and `T_UPDATE_PRICES`.

The order in which you call the setters does not matter, elements that are empty are left out, and characters that XML
does not allow are removed. Texts have to be UTF-8; bytes that are not become a question mark. The enums in
`TemplateProvider\BMEcat\Type` contain the values that the standard knows. Setters also take a string where it allows
values of your own, or where a receiver wants something else.

### Checking a catalog

Nothing is checked unless you ask for it, so one bad article does not stop an export:

```php
foreach ($builder->validate() as $violation) {
    echo $violation, PHP_EOL; // Article "SCREW-8": BMECAT/T_NEW_CATALOG/ARTICLE/ARTICLE_DETAILS/EAN has 15 characters, 14 are allowed: "400638133393112".
}

$builder->assertValid(); // throws an InvalidDocumentException if there is any violation
```

Checked are missing and repeated elements, elements that are left out although they say something (an image without a
source, a status without a text), lengths, numbers, dates, listed values, and in a whole catalog that article
and group numbers are unique and assignments name existing ones. Of languages, currencies, countries and units only the
form is checked, not whether the code exists.

Many receivers have rules of their own, for example the purpose `safety_data_sheet`, which BMEcat 1.2 does not know. Their
documentation decides.

### Large catalogs

`CatalogWriter` writes one article after the other. The articles can come from a generator, so only one of them is in
memory. The file is the same as with `toString()`, and it appears only when it is complete. An existing file keeps its
permissions, and a link stays a link:

```php
use TemplateProvider\BMEcat\CatalogWriter;

$articles = (static function () use ($article): Generator {
    // read them from your database here
    yield $article;
})();

$catalog->setArticles(null);

(new CatalogWriter(DocumentBuilder::create()))->write(
    'catalog.xml',
    $document,
    $articles,
    groupMaps: [],
    onInvalidArticle: static function (NewCatalogArticle $article, array $violations): bool {
        error_log(implode(PHP_EOL, $violations));

        return false; // leaves the article out, together with its assignments to groups; true writes it anyway
    },
);
```

Without `onInvalidArticle` the articles are not checked. With it, a new catalog also reports article numbers that are used
twice. `groupMaps` takes the assignments of articles to groups (`ArticleToCatalogGroupMap`) and is read after the
articles.

After an exception nothing is left of the unfinished file. If your generator or callback ends the script with `exit`, or the
process is killed, a file such as `catalog.xml.1a2b3c4d.tmp` stays next to the target; you can delete it.

Measured once with invented articles on a busy machine, so only the proportions say something
([tools/benchmark.php](tools/benchmark.php) in the repository):

| Articles | File | `toString()` | `CatalogWriter` | `CatalogWriter` with a check |
|---|---|---|---|---|
| 5000 | 37 MB | 5 s, 174 MB | 4 s, 58 MB | 7 s, 58 MB |
| 50000 | 366 MB | 38 s, 1480 MB | 48 s, 57 MB | 80 s, 61 MB |

## Limits

- BMEcat 1.2 only. For BMEcat 2005, which has other names for many elements, see
  [naugrim/bmecat](https://packagist.org/packages/naugrim/bmecat).
- `USER_DEFINED_EXTENSIONS` has no class. `PUBLIC_KEY` in an address lacks the attribute `type`
  that the standard requires.
- It writes catalogs and does not read them.

## Upgrade

### From 1.x to 3.0

There is no version 2. All classes of 1.2 still exist, and the methods of the nodes take the same arguments. What
you may have to change is in section 3.

**1. The output follows the standard now.** Before the switch, let your receiver import a test file. If it relies on the
old form, keep that with one line:

```diff
 $builder = new DocumentBuilder();
+$builder->setFormat(OutputFormat::Version1);
```

What is different in the new form, which is the default:

| 1.x | 3.0 | Risk for a receiver that reads the old files |
|---|---|---|
| `SUPPLIER_AID` at the end of `ARTICLE` (1.2.0 only) | at the beginning, as in 1.1 | none for XML software that finds elements by name; the standard order for all others |
| `CATALOG_ID` before `LANGUAGE`, `SUPPLIER` before `BUYER`, `CATALOG_GROUP_SYSTEM` after the articles | in the order of the standard | the same |
| `CATALOG_SYSTEM_NAME`, `CATALOG_SYSTEM_DESCRIPTION` | `GROUP_SYSTEM_NAME`, `GROUP_SYSTEM_DESCRIPTION` | low: only if it was set up for the wrong name |
| `4.0` | `4` | low: the same number, and many receivers ask for whole numbers |
| empty elements such as `<EAN/>` or with blanks only, a `MIME` without `MIME_SOURCE` | left out | medium: check this if an empty element is meant to delete a value at the receiver |
| `xsi:noNamespaceSchemaLocation` with the schema of XHTML | gone | none, it had no meaning |

**2. These corrections apply to both forms,** because the old output was unusable or wrong:

| 1.x | 3.0 |
|---|---|
| a control character in a text makes the whole file unreadable; in an attribute it becomes `U+FFFD` | the character is removed |
| a null byte cuts off the text after it | the null byte is removed |
| bytes that are not UTF-8 stay in the file | each becomes a question mark |
| `1.0E-5`, `nan` | `0.00001`; an `InvalidNumberException` |
| `<TERRITORY><entry>DE</entry></TERRITORY>`, also with agreements, feature groups and templates | `<TERRITORY>DE</TERRITORY>` |
| `<PRICE_FLAG price_type="…">` | `<PRICE_FLAG type="…">` |
| dates of agreements and limited prices have the type `generation_date`, the address of the supplier `buyer` | the type that belongs to the place, unless you set one |
| a feature with a text as variants loses its variants and its value | the variants are written; `setVariantList()` replaces the text |
| classification systems, `T_UPDATE_PRODUCTS` and `T_UPDATE_PRICES` throw an exception | they work |
| the second `toString()` throws an exception | it works |

**3. In your code**

- PHP 8.3 or later is required.
- `jms/serializer` and `symfony/expression-language` are not installed any more. If other code of yours needs them, require
  them yourself.
- `DocumentBuilder` has no constructor arguments, no `getSerializer()`, no `getContext()`, and `create()` takes no
  serializer. PHP ignores additional arguments without a word, so look for them. A class of yours that extends it must not
  call `parent::__construct()` or use `$serializer` and `$context`.
- Null values cannot be written any more (`getContext()->setSerializeNull(true)`). Complete documents with them could not
  be read, because they declared `xsi` twice, and BMEcat does not know them.
- A class of yours that extends a node is written like that node. Attributes of the serializer on its properties have no
  effect, so elements of your own are not possible, and values come from the getters. A class that only implements
  `NodeInterface` throws a `LogicException` ("BMEcat has no element for ...") when the document is written or checked.
- If a class of yours overrides one of these setters, widen its parameter in the same way: `Address`, `ArticlePrice`,
  `ArticleReference`, `ArticleStatus`, `BuyerId`, `CatalogStructure`, `FeatureTemplate` and `PriceFlag::setType()` and
  `Mime::setPurpose()` also take an enum, `Supplier::setId()` has a second parameter. Some protected properties have
  changed: `Supplier::$id`, `Document::$catalog`, `AllowedValueIdRef::$order`, `UpdateProducts::$type`,
  `UpdatePrices::$type` and those for the namespace in `Document`.
- A document has one transaction: `setUpdatePrices()` removes the catalog set before. Getters of the others throw a
  `LogicException` instead of an `Error`.
- `UpdateProducts::setType()` and `UpdatePrices::setType()` are deprecated, because BMEcat has no such type. Use
  `setPreviousVersion()`:

```diff
-$update->setType(1);
+$update->setPreviousVersion(1);
```

## Origin and license

The library started from [se/bmecat](https://packagist.org/packages/se/bmecat) by Sven Eisenschmidt and
[naugrim/bmecat](https://packagist.org/packages/naugrim/bmecat) by Erik Anders. Like these it is under the
[MIT License](LICENSE); up to 1.2.0 it was published under LGPL-3.0-or-later.

[Changelog](CHANGELOG.md) · [Report a security problem](SECURITY.md) · [Development](AGENTS.md)
