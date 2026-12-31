<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Type;

/**
 * Your own types begin with udp_ and are passed as a string.
 */
enum PriceType: string
{
    case NetList = 'net_list';

    case GrossList = 'gros_list';

    case NetCustomer = 'net_customer';

    case RecommendedRetail = 'nrp';

    case NetCustomerExpress = 'net_customer_exp';
}
