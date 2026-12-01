<?php

declare(strict_types=1);

namespace WpmuDisableMediaDelete\Admin;

use WpmuDisableMediaDelete\Config\MediaDeleteConfigInterface;
use WpmuDisableMediaDelete\Feedback\DeletionBlockedMessage;
use WpmuDisableMediaDelete\Hookable;
use WpService\Contracts\AddAction;
use WpService\Contracts\WpAdminNotice;

/**
 * Informs users up front, on the media library screen, that media cannot be deleted.
 */
class MediaDeletionDisabledNotice implements Hookable
{
    public function __construct(
        private AddAction&WpAdminNotice $wpService,
        private MediaDeleteConfigInterface $config,
        private DeletionBlockedMessage $message,
    ) {}

    public function addHooks(): void
    {
        if (!$this->config->isMediaDeleteDisabled()) {
            return;
        }

        $this->wpService->addAction('load-upload.php', [$this, 'registerNotice']);
    }

    public function registerNotice(): void
    {
        $this->wpService->addAction('admin_notices', [$this, 'printNotice']);
    }

    public function printNotice(): void
    {
        $this->wpService->wpAdminNotice($this->message->getMessage(), ['type' => 'warning']);
    }
}
