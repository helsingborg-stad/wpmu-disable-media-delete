<?php

declare(strict_types=1);

namespace WpmuDisableMediaDelete\Feedback;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use WpService\Implementations\FakeWpService;

#[CoversClass(RequestAwareDeletionBlockedFeedback::class)]
class RequestAwareDeletionBlockedFeedbackTest extends TestCase
{
    public function testSendsJsonErrorDuringAjaxRequest(): void
    {
        $wpService = $this->createWpService(doingAjax: true);

        $this->createFeedback($wpService)->notify();

        static::assertSame([[['message' => $this->expectedMessage($wpService)], 403]], $wpService->methodCalls['wpSendJsonError']);
        static::assertArrayNotHasKey('wpDie', $wpService->methodCalls);
    }

    public function testDoesNothingDuringRestRequest(): void
    {
        $wpService = $this->createWpService(servingRest: true);

        $this->createFeedback($wpService)->notify();

        static::assertArrayNotHasKey('wpSendJsonError', $wpService->methodCalls);
        static::assertArrayNotHasKey('wpDie', $wpService->methodCalls);
    }

    public function testDiesWithMessageDuringRegularRequest(): void
    {
        $wpService = $this->createWpService();
        $message = new DeletionBlockedMessage($wpService);

        $this->createFeedback($wpService)->notify();

        static::assertSame(
            [[$message->getMessage(), $message->getTitle(), ['response' => 403, 'back_link' => true]]],
            $wpService->methodCalls['wpDie'],
        );
        static::assertArrayNotHasKey('wpSendJsonError', $wpService->methodCalls);
    }

    private function createFeedback(FakeWpService $wpService): RequestAwareDeletionBlockedFeedback
    {
        return new RequestAwareDeletionBlockedFeedback($wpService, new DeletionBlockedMessage($wpService));
    }

    private function createWpService(bool $doingAjax = false, bool $servingRest = false): FakeWpService
    {
        return new FakeWpService([
            '__' => static fn(string $text) => $text,
            'wpDoingAjax' => $doingAjax,
            'wpIsServingRestRequest' => $servingRest,
        ]);
    }

    private function expectedMessage(FakeWpService $wpService): string
    {
        return (new DeletionBlockedMessage($wpService))->getMessage();
    }
}
