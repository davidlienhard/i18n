<?php declare(strict_types=1);

namespace DavidLienhard;

use DavidLienhard\i18n\i18n;
use DavidLienhard\i18n\i18nInterface;
use League\Flysystem\Filesystem;
use League\Flysystem\InMemory\InMemoryFilesystemAdapter;
use PHPUnit\Framework\TestCase;

class i18nTest extends TestCase
{
    /** @covers \DavidLienhard\Config\Config */
    public function testCanBeCreated(): void
    {
        $config = new i18n();
        $this->assertInstanceOf(i18n::class, $config);
        $this->assertInstanceOf(i18nInterface::class, $config);
    }

    public function testUsesProvidedFilesystems(): void
    {
        $sourceFilesystem = new Filesystem(new InMemoryFilesystemAdapter());
        $cacheFilesystem = new Filesystem(new InMemoryFilesystemAdapter());
        $config = new i18n(
            sourceFilesystem: $sourceFilesystem,
            cacheFilesystem: $cacheFilesystem
        );

        $this->assertSame(
            $sourceFilesystem,
            (new \ReflectionProperty(i18n::class, "sourceFilesystem"))->getValue($config)
        );
        $this->assertSame(
            $cacheFilesystem,
            (new \ReflectionProperty(i18n::class, "cacheFilesystem"))->getValue($config)
        );
    }
}
