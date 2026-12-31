<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Node;

use JMS\Serializer\Annotation as Serializer;

#[Serializer\XmlRoot('FEATURE_GROUP')]
class FeatureGroup extends AbstractNode
{
    #[Serializer\Expose]
    #[Serializer\Type('string')]
    #[Serializer\SerializedName('FEATURE_GROUP_ID')]
    protected string $featureGroupId = '';

    #[Serializer\Expose]
    #[Serializer\Type('string')]
    #[Serializer\SerializedName('FEATURE_GROUP_NAME')]
    protected string $featureGroupName = '';

    /** @var null|array<FeatureTemplate> */
    #[Serializer\Expose]
    #[Serializer\Type('array<' . FeatureTemplate::class . '>')]
    #[Serializer\XmlList(entry: 'FEATURE_TEMPLATE', inline: true)]
    protected ?array $featureTemplates = null;

    #[Serializer\Expose]
    #[Serializer\Type('string')]
    #[Serializer\SerializedName('FEATURE_GROUP_DESCR')]
    protected ?string $featureGroupDescription = null;

    public function getFeatureGroupId(): string
    {
        return $this->featureGroupId;
    }

    public function setFeatureGroupId(string $featureGroupId): void
    {
        $this->featureGroupId = $featureGroupId;
    }

    public function getFeatureGroupName(): string
    {
        return $this->featureGroupName;
    }

    public function setFeatureGroupName(string $featureGroupName): void
    {
        $this->featureGroupName = $featureGroupName;
    }

    /**
     * @return null|array<FeatureTemplate>
     */
    public function getFeatureTemplates(): ?array
    {
        return $this->featureTemplates;
    }

    /**
     * @param null|array<FeatureTemplate> $featureTemplates
     */
    public function setFeatureTemplates(?array $featureTemplates): void
    {
        $this->featureTemplates = $featureTemplates;
    }

    public function getFeatureGroupDescription(): ?string
    {
        return $this->featureGroupDescription;
    }

    public function setFeatureGroupDescription(?string $featureGroupDescription): void
    {
        $this->featureGroupDescription = $featureGroupDescription;
    }
}
