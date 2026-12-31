<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Type;

enum PriceFlagType: string
{
    case IncludesFreight = 'incl_freight';

    case IncludesPacking = 'incl_packing';

    case IncludesInsurance = 'incl_assurance';

    case IncludesDuty = 'incl_duty';
}
