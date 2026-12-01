<?php

declare(strict_types=1);

namespace WpmuDisableMediaDelete\Feedback;

use WpService\Contracts\IsAdmin;
use WpService\Contracts\WpDie;
use WpService\Contracts\WpDoingAjax;
use WpService\Contracts\WpDoingCron;
use WpService\Contracts\WpIsServingRestRequest;
use WpService\Contracts\WpSendJsonError;

/**
 * Gives feedback in the format expected by the current request type.
 *
 * Only interactive admin requests get a message. CLI, cron, REST and front-end requests are left alone:
 * the deletion is still blocked (wp_delete_attachment() returns false), but the request is not ended,
 * so scripts such as cron events can continue running.
 */
class RequestAwareDeletionBlockedFeedback implements DeletionBlockedFeedbackInterface
{
    private const HTTP_FORBIDDEN = 403;

    public function __construct(
        private WpDoingAjax&WpDoingCron&WpIsServingRestRequest&IsAdmin&WpSendJsonError&WpDie $wpService,
        private DeletionBlockedMessage $message,
        private bool $isCli,
    ) {}

    public function notify(): void
    {
        if ($this->isCli || $this->wpService->wpDoingCron() || $this->wpService->wpIsServingRestRequest()) {
            return;
        }

        if ($this->wpService->wpDoingAjax()) {
            $this->wpService->wpSendJsonError(['message' => $this->message->getMessage()], self::HTTP_FORBIDDEN);
            return;
        }

        if (!$this->wpService->isAdmin()) {
            return;
        }

        $this->wpService->wpDie($this->message->getMessage(), $this->message->getTitle(), [
            'response' => self::HTTP_FORBIDDEN,
            'back_link' => true,
        ]);
    }
}
