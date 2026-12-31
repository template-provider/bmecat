<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Type;

enum FeatureTemplateType: string
{
    case FreeEntry = 'free_entry';

    case Defaults = 'defaults';
}
