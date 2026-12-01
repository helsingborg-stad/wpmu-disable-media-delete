<?php

declare(strict_types=1);

namespace WpmuDisableMediaDelete\Feedback;

use WpService\Contracts\WpDie;
use WpService\Contracts\WpDoingAjax;
use WpService\Contracts\WpIsServingRestRequest;
use WpService\Contracts\WpSendJsonError;

/**
 * Gives feedback in the format expected by the current request type.
 *
 * REST requests are left alone, since core already responds with an error when deletion is prevented.
 */
class RequestAwareDeletionBlockedFeedback implements DeletionBlockedFeedbackInterface
{
    private const HTTP_FORBIDDEN = 403;

    public function __construct(
        private WpDoingAjax&WpIsServingRestRequest&WpSendJsonError&WpDie $wpService,
        private DeletionBlockedMessage $message,
    ) {}

    public function notify(): void
    {
        if ($this->wpService->wpIsServingRestRequest()) {
            return;
        }

        if ($this->wpService->wpDoingAjax()) {
            $this->wpService->wpSendJsonError(['message' => $this->message->getMessage()], self::HTTP_FORBIDDEN);
            return;
        }

        $this->wpService->wpDie($this->message->getMessage(), $this->message->getTitle(), [
            'response' => self::HTTP_FORBIDDEN,
            'back_link' => true,
        ]);
    }
}
