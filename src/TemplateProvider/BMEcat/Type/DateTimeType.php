<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Type;

enum DateTimeType: string
{
    case Generation = 'generation_date';

    case AgreementStart = 'agreement_start_date';

    case AgreementEnd = 'agreement_end_date';

    case ValidStart = 'valid_start_date';

    case ValidEnd = 'valid_end_date';
}
