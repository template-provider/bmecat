<?php

declare(strict_types = 1);

namespace TemplateProvider\BMEcat\Tests\Unit;

use PHPUnit\Framework\TestCase;

final class ReadmeTest extends TestCase
{
    private string $directory;

    protected function setUp(): void
    {
        $this->directory = sys_get_temp_dir() . '/bmecat-readme-' . bin2hex(random_bytes(6));
        mkdir($this->directory);
    }

    protected function tearDown(): void
    {
        foreach (['example.php', 'catalog.xml'] as $file) {
            if (is_file($this->directory . '/' . $file)) {
                unlink($this->directory . '/' . $file);
            }
        }

        rmdir($this->directory);
    }

    public function test_the_examples_run_one_after_the_other_and_print_what_the_readme_shows(): void
    {
        $readme = (string) file_get_contents(__DIR__ . '/../../README.md');
        self::assertSame(1, preg_match('/^```xml\n(.*?)^```$/ms', $readme, $xml));
        self::assertSame(3, preg_match_all('/^```php\n(.*?)^```$/ms', $readme, $php));

        $autoload = var_export(\dirname(__DIR__, 2) . '/vendor/autoload.php', true);
        file_put_contents($this->directory . '/example.php', "<?php\nrequire " . $autoload . ";\n" . implode("\n", $php[1]));
        exec('cd ' . escapeshellarg($this->directory) . ' && ' . escapeshellarg(PHP_BINARY) . ' example.php 2>&1', $output, $status);

        self::assertSame(rtrim($xml[1]), implode("\n", $output));
        self::assertSame(0, $status);
        self::assertStringEqualsFile($this->directory . '/catalog.xml', $xml[1]);
    }
}
