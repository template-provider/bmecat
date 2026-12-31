<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Type;

/**
 * Who gave a buyer or supplier its number.
 */
enum PartnerIdType: string
{
    case Duns = 'duns';

    case Iln = 'iln';

    case BuyerSpecific = 'buyer_specific';

    case SupplierSpecific = 'supplier_specific';
}
