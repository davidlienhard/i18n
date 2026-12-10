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

    public function testEscapesTrailingBackslashInCompiledTranslation(): void
    {
        $config = new i18n(prefix: "I18nEscapingRegression");
        $method = new \ReflectionMethod(i18n::class, "createCacheFile");
        $generatedCode = $method->invoke($config, ["path" => "ends with\\"]);

        eval(substr($generatedCode, 5));

        $this->assertSame("ends with\\", \I18nEscapingRegression::path);
    }
}
