<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Type;

enum ReferenceType: string
{
    case SparePart = 'sparepart';

    case Similar = 'similar';

    case FollowUp = 'followup';

    case Mandatory = 'mandatory';

    case Select = 'select';

    case Accessories = 'accessories';

    case DifferentOrderUnit = 'diff_orderunit';

    case ConsistsOf = 'consists_of';

    case Others = 'others';
}
