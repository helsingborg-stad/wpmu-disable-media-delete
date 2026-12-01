<?php

declare(strict_types=1);

namespace WpmuDisableMediaDelete;

use WpmuDisableMediaDelete\Admin\GridDeleteFeedbackScript;
use WpmuDisableMediaDelete\Admin\MediaDeletionDisabledNotice;
use WpmuDisableMediaDelete\Config\MediaDeleteConfigInterface;
use WpmuDisableMediaDelete\Feedback\DeletionBlockedMessage;
use WpmuDisableMediaDelete\Feedback\RequestAwareDeletionBlockedFeedback;
use WpService\WpService;

/**
 * Composition root: wires the plugin's features together.
 */
class App implements Hookable
{
    public function __construct(
        private WpService $wpService,
        private MediaDeleteConfigInterface $config,
    ) {}

    public function addHooks(): void
    {
        foreach ($this->createHookables() as $hookable) {
            $hookable->addHooks();
        }
    }

    /**
     * @return Hookable[]
     */
    private function createHookables(): array
    {
        $message = new DeletionBlockedMessage($this->wpService);
        $feedback = new RequestAwareDeletionBlockedFeedback($this->wpService, $message, PHP_SAPI === 'cli');

        return [
            new PreventAttachmentDeletion($this->wpService, $this->config, $feedback),
            new MediaDeletionDisabledNotice($this->wpService, $this->config, $message),
            new GridDeleteFeedbackScript($this->wpService, $this->config, $message),
        ];
    }
}
