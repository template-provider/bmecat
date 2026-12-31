<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Type;

/**
 * The root of a tree of groups, a group with groups in it, and a group without. Classification groups have no root.
 */
enum GroupType: string
{
    case Root = 'root';

    case Node = 'node';

    case Leaf = 'leaf';
}
