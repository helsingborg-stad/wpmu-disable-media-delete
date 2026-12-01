<?php

declare(strict_types=1);

namespace WpmuDisableMediaDelete\Admin;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use WpmuDisableMediaDelete\Feedback\DeletionBlockedMessage;
use WpmuDisableMediaDelete\TestDoubles\FakeMediaDeleteConfig;
use WpService\Implementations\FakeWpService;

#[CoversClass(GridDeleteFeedbackScript::class)]
class GridDeleteFeedbackScriptTest extends TestCase
{
    public function testDoesNotAddHooksWhenMediaDeleteIsNotDisabled(): void
    {
        $wpService = $this->createWpService();

        $this->createScript($wpService, false)->addHooks();

        static::assertArrayNotHasKey('addAction', $wpService->methodCalls);
    }

    public function testAddsScriptOnAdminEnqueueScriptsWhenMediaDeleteIsDisabled(): void
    {
        $wpService = $this->createWpService();

        $this->createScript($wpService, true)->addHooks();

        static::assertSame('admin_enqueue_scripts', $wpService->methodCalls['addAction'][0][0]);
    }

    public function testAttachesInlineScriptToMediaModels(): void
    {
        $wpService = $this->createWpService();

        $this->createScript($wpService, true)->addInlineScript();

        static::assertSame('media-models', $wpService->methodCalls['wpAddInlineScript'][0][0]);
    }

    public function testInlineScriptContainsEncodedMessageAndTargetsDeleteRequests(): void
    {
        $wpService = $this->createWpService();

        $this->createScript($wpService, true)->addInlineScript();

        $script = $wpService->methodCalls['wpAddInlineScript'][0][1];
        static::assertStringContainsString('"encoded message"', $script);
        static::assertStringContainsString('action=delete-post', $script);
    }

    private function createScript(FakeWpService $wpService, bool $isMediaDeleteDisabled): GridDeleteFeedbackScript
    {
        return new GridDeleteFeedbackScript($wpService, new FakeMediaDeleteConfig($isMediaDeleteDisabled), new DeletionBlockedMessage($wpService));
    }

    private function createWpService(): FakeWpService
    {
        return new FakeWpService([
            '__' => static fn(string $text) => $text,
            'addAction' => true,
            'wpAddInlineScript' => true,
            'wpJsonEncode' => '"encoded message"',
        ]);
    }
}
