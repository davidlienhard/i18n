<?php declare(strict_types=1);

namespace DavidLienhard;

use DavidLienhard\i18n\i18n;
use DavidLienhard\i18n\i18nInterface;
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

    public function testCacheHashIncludesSettingsThatAffectCompiledTranslations(): void
    {
        $config = new i18n();
        (new \ReflectionProperty(i18n::class, "langFilePath"))->setValue($config, "lang/en.yml");
        $method = new \ReflectionMethod(i18n::class, "getCacheHash");
        $initialHash = $method->invoke($config);

        $config->setMergeFallback(true);
        $this->assertNotSame($initialHash, $method->invoke($config));

        $config = new i18n();
        (new \ReflectionProperty(i18n::class, "langFilePath"))->setValue($config, "lang/en.yml");
        $initialHash = $method->invoke($config);
        $config->setSectionSeparator("-");
        $this->assertNotSame($initialHash, $method->invoke($config));
    }
}
