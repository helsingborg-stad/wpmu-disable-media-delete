<?php

declare(strict_types=1);

namespace WpmuDisableMediaDelete;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use WpmuDisableMediaDelete\Feedback\DeletionBlockedFeedbackInterface;
use WpmuDisableMediaDelete\TestDoubles\FakeMediaDeleteConfig;
use WpService\Implementations\FakeWpService;

#[CoversClass(PreventAttachmentDeletion::class)]
class PreventAttachmentDeletionTest extends TestCase
{
    public function testDoesNotAddFilterWhenMediaDeleteIsNotDisabled(): void
    {
        $wpService = new FakeWpService(['addFilter' => true]);

        (new PreventAttachmentDeletion($wpService, new FakeMediaDeleteConfig(false), $this->createFeedbackSpy()))->addHooks();

        static::assertArrayNotHasKey('addFilter', $wpService->methodCalls);
    }

    public function testAddsPreDeleteAttachmentFilterWhenMediaDeleteIsDisabled(): void
    {
        $wpService = new FakeWpService(['addFilter' => true]);

        (new PreventAttachmentDeletion($wpService, new FakeMediaDeleteConfig(true), $this->createFeedbackSpy()))->addHooks();

        static::assertSame('pre_delete_attachment', $wpService->methodCalls['addFilter'][0][0]);
    }

    public function testFilterRunsLastSoOtherShortCircuitsAreRespected(): void
    {
        $wpService = new FakeWpService(['addFilter' => true]);

        (new PreventAttachmentDeletion($wpService, new FakeMediaDeleteConfig(true), $this->createFeedbackSpy()))->addHooks();

        static::assertSame(PHP_INT_MAX, $wpService->methodCalls['addFilter'][0][2]);
    }

    public function testPassesThroughWhenAnotherFilterAlreadyShortCircuitedDeletion(): void
    {
        $feedback = $this->createFeedbackSpy();
        $sut = new PreventAttachmentDeletion(new FakeWpService(), new FakeMediaDeleteConfig(true), $feedback);

        $result = $sut->preventDeletion(true);

        static::assertTrue($result);
        static::assertSame(0, $feedback->notifyCount);
    }

    public function testPreventDeletionReturnsFalseAndNotifiesUser(): void
    {
        $feedback = $this->createFeedbackSpy();
        $sut = new PreventAttachmentDeletion(new FakeWpService(), new FakeMediaDeleteConfig(true), $feedback);

        $result = $sut->preventDeletion(null);

        static::assertFalse($result);
        static::assertSame(1, $feedback->notifyCount);
    }

    private function createFeedbackSpy(): DeletionBlockedFeedbackInterface
    {
        return new class implements DeletionBlockedFeedbackInterface {
            public int $notifyCount = 0;

            public function notify(): void
            {
                $this->notifyCount++;
            }
        };
    }
}
