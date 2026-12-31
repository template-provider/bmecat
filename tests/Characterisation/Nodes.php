<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Tests\Characterisation;

use LogicException;
use ReflectionMethod;
use TemplateProvider\BMEcat\Node\Agreement;
use TemplateProvider\BMEcat\Node\AllowedValue;
use TemplateProvider\BMEcat\Node\AllowedValueIdRef;
use TemplateProvider\BMEcat\Node\ArticleFeature;
use TemplateProvider\BMEcat\Node\ArticleFeatures;
use TemplateProvider\BMEcat\Node\ArticlePrice;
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
use TemplateProvider\BMEcat\Node\FeatureGroup;
use TemplateProvider\BMEcat\Node\FeatureSystem;
use TemplateProvider\BMEcat\Node\FeatureTemplate;
use TemplateProvider\BMEcat\Node\FeatureValue;
use TemplateProvider\BMEcat\Node\Keyword;
use TemplateProvider\BMEcat\Node\Mime;
use TemplateProvider\BMEcat\Node\NewCatalogArticle;
use TemplateProvider\BMEcat\Node\NodeInterface;
use TemplateProvider\BMEcat\Node\SpecialTreatmentClass;
use TemplateProvider\BMEcat\Node\Synonym;
use TemplateProvider\BMEcat\Node\Territory;
use TemplateProvider\BMEcat\Node\Unit;
use TemplateProvider\BMEcat\Node\UpdatePricesArticle;
use TemplateProvider\BMEcat\Node\UpdateProductsArticle;
use TemplateProvider\BMEcat\Node\Variant;

/**
 * Creates every node of version 1.2.0, using only the methods which that version had.
 */
final class Nodes
{
    /** The class of the elements in a list, by setter or by class and setter */
    private const array ELEMENTS = [
        'ArticleFeatures::setFeatures' => ArticleFeature::class,
        'ClassificationGroupFeatureTemplates::setFeatureTemplates' => ClassificationGroupFeatureTemplate::class,
        'ClassificationSystemFeatureTemplates::setFeatureTemplates' => ClassificationSystemFeatureTemplate::class,
        'FeatureAllowedValues::setAllowedValues' => AllowedValueIdRef::class,
        'UpdatePrices::setArticles' => UpdatePricesArticle::class,
        'UpdateProducts::setArticles' => UpdateProductsArticle::class,
        'setAgreements' => Agreement::class,
        'setAllowedValues' => AllowedValue::class,
        'setArticleReferences' => ArticleReference::class,
        'setArticleStatus' => ArticleStatus::class,
        'setArticleToCatalogGroups' => ArticleToCatalogGroupMap::class,
        'setArticles' => NewCatalogArticle::class,
        'setBuyerAids' => BuyerAid::class,
        'setCatalogGroupSystems' => CatalogGroupSystem::class,
        'setCatalogStructures' => CatalogStructure::class,
        'setClassificationGroups' => ClassificationGroup::class,
        'setClassificationSystems' => ClassificationSystem::class,
        'setFeatureGroup' => FeatureGroup::class,
        'setFeatureTemplates' => FeatureTemplate::class,
        'setFeatures' => ArticleFeatures::class,
        'setFeaturesSystems' => FeatureSystem::class,
        'setKeywords' => Keyword::class,
        'setLevelName' => ClassificationSystemLevelName::class,
        'setMimes' => Mime::class,
        'setPrices' => ArticlePrice::class,
        'setSpecialTreatmentClasses' => SpecialTreatmentClass::class,
        'setSynonyms' => Synonym::class,
        'setTerritories' => Territory::class,
        'setUnits' => Unit::class,
        'setValue' => FeatureValue::class,
        'setVariants' => Variant::class,
    ];

    /**
     * @return array<string, array<string, string>> class without namespace => method => signature
     */
    public static function api(): array
    {
        $api = [];
        $json = json_decode((string) file_get_contents(__DIR__ . '/../Fixtures/1.2.0/api.json'), true, 512, JSON_THROW_ON_ERROR);

        foreach (\is_array($json) ? $json : [] as $class => $methods) {
            $api[(string) $class] = [];

            foreach (\is_array($methods) ? $methods : [] as $method => $signature) {
                \assert(\is_string($signature));
                $api[(string) $class][(string) $method] = $signature;
            }
        }

        return $api;
    }

    public static function empty(string $name): NodeInterface
    {
        /** @var class-string<NodeInterface> $class */
        $class = 'TemplateProvider\BMEcat\Node\\' . $name;

        return NewCatalogArticle::class === $class ? new NewCatalogArticle('id') : new $class();
    }

    /**
     * Every setter gets a value, every list two elements.
     */
    public static function full(string $name): NodeInterface
    {
        $node = self::empty($name);

        foreach (self::api()[$name] as $method => $signature) {
            if (str_starts_with($method, 'set')) {
                (new ReflectionMethod($node, $method))->invoke($node, self::value($name, $method, $signature));
            }
        }

        return $node;
    }

    private static function value(string $class, string $method, string $signature): mixed
    {
        $type = 1 === preg_match('/^\(\??([\w\\\]+)/', $signature, $match) ? $match[1] : throw new LogicException($signature);
        $element = self::ELEMENTS[$class . '::' . $method] ?? self::ELEMENTS[$method] ?? '';

        return match ($type) {
            'array' => [self::full(self::name($element)), self::full(self::name($element))],
            'bool' => true,
            'float' => 1.5,
            'int' => 3,
            'string' => lcfirst(substr($method, 3)) . ' <&> "ü"',
            default => self::full(self::name($type)),
        };
    }

    private static function name(string $class): string
    {
        return substr((string) strrchr($class, '\\'), 1);
    }
}
