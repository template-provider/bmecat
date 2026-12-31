<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Type;

enum ArticleStatusType: string
{
    case Bargain = 'bargain';

    case NewArticle = 'new_article';

    case OldArticle = 'old_article';

    case Unused = 'new';

    case Used = 'used';

    case Refurbished = 'refurbished';

    case CoreArticle = 'core_article';

    case Others = 'others';
}
