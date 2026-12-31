<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Type;

enum MimePurpose: string
{
    case Thumbnail = 'thumbnail';

    case Normal = 'normal';

    case Detail = 'detail';

    case DataSheet = 'data_sheet';

    case Logo = 'logo';

    case Others = 'others';
}
