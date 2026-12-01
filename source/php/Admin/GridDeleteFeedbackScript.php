<?php

declare(strict_types=1);

namespace WpmuDisableMediaDelete\Admin;

use WpmuDisableMediaDelete\Config\MediaDeleteConfigInterface;
use WpmuDisableMediaDelete\Feedback\DeletionBlockedMessage;
use WpmuDisableMediaDelete\Hookable;
use WpService\Contracts\AddAction;
use WpService\Contracts\WpAddInlineScript;
use WpService\Contracts\WpJsonEncode;

/**
 * The media grid and modal delete attachments over AJAX and silently ignore failures.
 * This script surfaces the server's rejection to the user.
 */
class GridDeleteFeedbackScript implements Hookable
{
    private const SCRIPT_HANDLE = 'media-models';

    private const SCRIPT_TEMPLATE = <<<'JS'
        (function ($, message) {
            $(document).ajaxComplete(function (event, xhr, settings) {
                var isDeleteRequest = typeof settings.data === 'string' && settings.data.indexOf('action=delete-post') !== -1;
                var isRejected = xhr.responseJSON && xhr.responseJSON.success === false;

                if (!isDeleteRequest || !isRejected) {
                    return;
                }

                window.alert(message);

                if (document.body.classList.contains('upload-php')) {
                    window.location.reload();
                }
            });
        })(jQuery, %s);
        JS;

    public function __construct(
        private AddAction&WpAddInlineScript&WpJsonEncode $wpService,
        private MediaDeleteConfigInterface $config,
        private DeletionBlockedMessage $message,
    ) {}

    public function addHooks(): void
    {
        if (!$this->config->isMediaDeleteDisabled()) {
            return;
        }

        $this->wpService->addAction('admin_enqueue_scripts', [$this, 'addInlineScript']);
    }

    public function addInlineScript(): void
    {
        $this->wpService->wpAddInlineScript(self::SCRIPT_HANDLE, sprintf(self::SCRIPT_TEMPLATE, $this->getEncodedMessage()));
    }

    private function getEncodedMessage(): string
    {
        $encodedMessage = $this->wpService->wpJsonEncode($this->message->getMessage());

        return $encodedMessage === false ? '""' : $encodedMessage;
    }
}
