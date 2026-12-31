<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Type;

/**
 * What an update does. The assignment of an article to a group can only be new or deleted.
 */
enum UpdateMode: string
{
    case New = 'new';

    case Update = 'update';

    case Delete = 'delete';
}
