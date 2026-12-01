<?php

declare(strict_types=1);

namespace WpmuDisableMediaDelete\Admin;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use WpmuDisableMediaDelete\Feedback\DeletionBlockedMessage;
use WpmuDisableMediaDelete\TestDoubles\FakeMediaDeleteConfig;
use WpService\Implementations\FakeWpService;

#[CoversClass(MediaDeletionDisabledNotice::class)]
class MediaDeletionDisabledNoticeTest extends TestCase
{
    public function testDoesNotAddHooksWhenMediaDeleteIsNotDisabled(): void
    {
        $wpService = $this->createWpService();

        $this->createNotice($wpService, false)->addHooks();

        static::assertArrayNotHasKey('addAction', $wpService->methodCalls);
    }

    public function testRegistersNoticeOnlyWhenMediaLibraryScreenLoads(): void
    {
        $wpService = $this->createWpService();

        $this->createNotice($wpService, true)->addHooks();

        static::assertSame('load-upload.php', $wpService->methodCalls['addAction'][0][0]);
    }

    public function testRegisterNoticeHooksIntoAdminNotices(): void
    {
        $wpService = $this->createWpService();

        $this->createNotice($wpService, true)->registerNotice();

        static::assertSame('admin_notices', $wpService->methodCalls['addAction'][0][0]);
    }

    public function testPrintNoticeShowsWarningWithMessage(): void
    {
        $wpService = $this->createWpService();

        $this->createNotice($wpService, true)->printNotice();

        $expectedMessage = (new DeletionBlockedMessage($wpService))->getMessage();
        static::assertSame([[$expectedMessage, ['type' => 'warning']]], $wpService->methodCalls['wpAdminNotice']);
    }

    private function createNotice(FakeWpService $wpService, bool $isMediaDeleteDisabled): MediaDeletionDisabledNotice
    {
        return new MediaDeletionDisabledNotice($wpService, new FakeMediaDeleteConfig($isMediaDeleteDisabled), new DeletionBlockedMessage($wpService));
    }

    private function createWpService(): FakeWpService
    {
        return new FakeWpService(['__' => static fn(string $text) => $text, 'addAction' => true]);
    }
}
