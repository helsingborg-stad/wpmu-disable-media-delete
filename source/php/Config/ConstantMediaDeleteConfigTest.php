<?php

declare(strict_types=1);

namespace WpmuDisableMediaDelete\Config;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(ConstantMediaDeleteConfig::class)]
class ConstantMediaDeleteConfigTest extends TestCase
{
    public function testDeletionIsNotDisabledWhenConstantIsUndefined(): void
    {
        $config = new ConstantMediaDeleteConfig('UNDEFINED_TEST_CONSTANT');

        static::assertFalse($config->isMediaDeleteDisabled());
    }

    #[DataProvider('constantValueProvider')]
    public function testDeletionIsDisabledOnlyWhenConstantIsTruthy(string $constantName, mixed $value, bool $expected): void
    {
        define($constantName, $value);

        $config = new ConstantMediaDeleteConfig($constantName);

        static::assertSame($expected, $config->isMediaDeleteDisabled());
    }

    public static function constantValueProvider(): array
    {
        return [
            'true' => ['TEST_DISABLE_MEDIA_DELETE_TRUE', true, true],
            'one' => ['TEST_DISABLE_MEDIA_DELETE_ONE', 1, true],
            'false' => ['TEST_DISABLE_MEDIA_DELETE_FALSE', false, false],
            'zero' => ['TEST_DISABLE_MEDIA_DELETE_ZERO', 0, false],
            'empty string' => ['TEST_DISABLE_MEDIA_DELETE_EMPTY', '', false],
        ];
    }

    public function testDefaultConstantNameIsPluginConstant(): void
    {
        static::assertSame('WPMU_DISABLE_MEDIA_DELETE', ConstantMediaDeleteConfig::DEFAULT_CONSTANT_NAME);
    }
}
