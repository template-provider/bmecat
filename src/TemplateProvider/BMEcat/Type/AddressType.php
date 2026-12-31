<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Type;

enum AddressType: string
{
    case Buyer = 'buyer';

    case Supplier = 'supplier';
}
