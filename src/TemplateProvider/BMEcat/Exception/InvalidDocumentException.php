<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Exception;

use RuntimeException;
use TemplateProvider\BMEcat\Validation\Violation;

class InvalidDocumentException extends RuntimeException
{
    /**
     * @param non-empty-list<Violation> $violations
     */
    public function __construct(public readonly array $violations)
    {
        $more = \count($violations) - 1;

        parent::__construct($violations[0] . (0 === $more ? '' : ' (and ' . $more . ' more)'));
    }
}
