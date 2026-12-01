<?php

declare(strict_types=1);

namespace WpmuDisableMediaDelete;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use WpmuDisableMediaDelete\TestDoubles\FakeMediaDeleteConfig;
use WpService\Implementations\FakeWpService;

#[CoversClass(App::class)]
class AppTest extends TestCase
{
    public function testRegistersNoHooksWhenMediaDeleteIsNotDisabled(): void
    {
        $wpService = $this->createWpService();

        (new App($wpService, new FakeMediaDeleteConfig(false)))->addHooks();

        static::assertSame([], $wpService->methodCalls);
    }

    public function testRegistersAllHooksWhenMediaDeleteIsDisabled(): void
    {
        $wpService = $this->createWpService();

        (new App($wpService, new FakeMediaDeleteConfig(true)))->addHooks();

        static::assertSame(['pre_delete_attachment'], array_column($wpService->methodCalls['addFilter'], 0));
        static::assertSame(['load-upload.php', 'admin_enqueue_scripts'], array_column($wpService->methodCalls['addAction'], 0));
    }

    private function createWpService(): FakeWpService
    {
        return new FakeWpService(['addFilter' => true, 'addAction' => true]);
    }
}
