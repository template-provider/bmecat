<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Xml;

use RuntimeException;
use SplFileObject;
use TemplateProvider\BMEcat\Exception\WriteException;

/**
 * A file that appears when it is complete: until then, the content goes into a temporary file next to it.
 *
 * @internal
 */
final class TargetFile
{
    private readonly string $file;

    private readonly string $temporary;

    private ?SplFileObject $stream;

    /**
     * @param string $file if it is a link, the file that it points to is replaced
     */
    public function __construct(string $file)
    {
        $target = is_link($file) ? realpath($file) : $file;

        if (false === $target) {
            throw new WriteException('The link ' . $file . ' points to nothing.');
        }

        $this->file = $target;
        $this->temporary = $target . '.' . bin2hex(random_bytes(4)) . '.tmp';

        try {
            $this->stream = new SplFileObject($this->temporary, 'x');
        } catch (RuntimeException $e) {
            throw new WriteException('Cannot write to ' . $this->temporary . '.', 0, $e);
        }

        // before anything is written: what only the owner may read stays that way
        if (is_file($this->file)) {
            chmod($this->temporary, (int) fileperms($this->file) & 0o777);
        }
    }

    public function write(string $text): void
    {
        if (\strlen($text) !== @$this->stream?->fwrite($text)) {
            throw new WriteException('Cannot write the catalog, the disk may be full.');
        }
    }

    /**
     * Puts the new file in the place of the old one.
     */
    public function commit(): void
    {
        $this->stream = null;

        if (!@rename($this->temporary, $this->file)) {
            throw new WriteException('Cannot write to ' . $this->file . '.');
        }
    }

    /**
     * Leaves the old file as it is.
     */
    public function discard(): void
    {
        $this->stream = null;
        unlink($this->temporary);
    }
}
