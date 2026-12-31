<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat;

enum OutputFormat
{
    /**
     * As BMEcat 1.2 defines it: its order and names of elements, whole numbers without decimals, no empty elements.
     */
    case Standard;

    /**
     * As versions 1.x of this library wrote it, for receivers that rely on it. It is not valid BMEcat.
     */
    case Version1;
}
