<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Tests\Unit;

/**
 * A stream that takes only the first ten bytes, like a disk that is full.
 */
final class FullDisk
{
    /** @var list<string> */
    public static array $calls = [];

    /** @var null|resource */
    public $context;

    private int $free = 10;

    public function stream_open(): bool
    {
        self::$calls = [];

        return true;
    }

    public function stream_write(string $data): int
    {
        $written = min($this->free, \strlen($data));
        $this->free -= $written;

        return $written;
    }

    /**
     * Nothing exists.
     */
    public function url_stat(): false
    {
        return false;
    }

    public function unlink(): bool
    {
        self::$calls[] = 'unlink';

        return true;
    }
}
