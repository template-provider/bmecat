<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Xml;

use JMS\Serializer\Context;
use JMS\Serializer\Exclusion\ExclusionStrategyInterface;
use JMS\Serializer\Metadata\ClassMetadata;
use JMS\Serializer\Metadata\PropertyMetadata;
use JMS\Serializer\SerializationContext;
use ReflectionProperty;
use TemplateProvider\BMEcat\Node\ArticleFeature;
use TemplateProvider\BMEcat\Node\Document;
use TemplateProvider\BMEcat\Node\Variants;

/**
 * Writes only one where BMEcat has alternatives: a transaction in a document, variants or values in a feature.
 *
 * @internal
 */
final class AlternativesStrategy implements ExclusionStrategyInterface
{
    public function shouldSkipClass(ClassMetadata $metadata, Context $context): bool
    {
        return false;
    }

    public function shouldSkipProperty(PropertyMetadata $property, Context $context): bool
    {
        $node = $context instanceof SerializationContext ? $context->getObject() : null;

        return match (true) {
            $node instanceof Document => \in_array($property->name, ['catalog', 'updateProducts', 'updatePrices'], true) && null === (new ReflectionProperty(Document::class, $property->name))->getValue($node),
            $node instanceof ArticleFeature => $this->isUnused($node, $property->name),
            default => false,
        };
    }

    private function isUnused(ArticleFeature $feature, string $property): bool
    {
        $hasVariantList = $feature->getVariantList() instanceof Variants;
        $hasVariants = !\in_array($feature->getVariants(), [null, '', '0'], true);
        $hasValue = !\in_array($feature->getValue(), [null, []], true);

        return match ($property) {
            'variantList' => !$hasVariantList,
            'variants' => $hasVariantList || ($hasValue && !$hasVariants),
            'value' => $hasVariantList || $hasVariants,
            default => false,
        };
    }
}
