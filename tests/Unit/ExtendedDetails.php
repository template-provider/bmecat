<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Tests\Unit;

use JMS\Serializer\Annotation as Serializer;
use TemplateProvider\BMEcat\Node\ArticleDetails;

final class ExtendedDetails extends ArticleDetails
{
    #[Serializer\SerializedName('EXTRA')]
    #[Serializer\Type('string')]
    public string $extra = 'own';
}
