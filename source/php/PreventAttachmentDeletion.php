<?php

declare(strict_types=1);

namespace WpmuDisableMediaDelete;

use WpmuDisableMediaDelete\Config\MediaDeleteConfigInterface;
use WpmuDisableMediaDelete\Feedback\DeletionBlockedFeedbackInterface;
use WpService\Contracts\AddFilter;

/**
 * Short-circuits wp_delete_attachment() so neither the attachment nor its files are removed.
 */
class PreventAttachmentDeletion implements Hookable
{
    /**
     * Run last, so that other filters short-circuiting deletion (e.g. moving to trash) take precedence.
     */
    private const FILTER_PRIORITY = PHP_INT_MAX;

    public function __construct(
        private AddFilter $wpService,
        private MediaDeleteConfigInterface $config,
        private DeletionBlockedFeedbackInterface $feedback,
    ) {}

    public function addHooks(): void
    {
        if (!$this->config->isMediaDeleteDisabled()) {
            return;
        }

        $this->wpService->addFilter('pre_delete_attachment', [$this, 'preventDeletion'], self::FILTER_PRIORITY);
    }

    /**
     * Returning a non-null value from `pre_delete_attachment` aborts the deletion.
     *
     * @param mixed $check Null unless an earlier filter already short-circuited the deletion.
     */
    public function preventDeletion(mixed $check): mixed
    {
        if ($check !== null) {
            return $check;
        }

        $this->feedback->notify();

        return false;
    }
}
