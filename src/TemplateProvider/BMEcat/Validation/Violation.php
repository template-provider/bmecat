<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Validation;

use Stringable;

/**
 * One place where a document differs from the standard.
 */
final readonly class Violation implements Stringable
{
    /**
     * @param string $path where, such as T_NEW_CATALOG/ARTICLE/ARTICLE_DETAILS/EAN
     * @param null|string $supplierAid the number of the article, if it is about one
     */
    public function __construct(
        public string $path,
        public string $message,
        public ?string $supplierAid = null,
    ) {}

    public function __toString(): string
    {
        return (null === $this->supplierAid ? '' : 'Article "' . $this->supplierAid . '": ') . $this->path . ' ' . $this->message;
    }
}
