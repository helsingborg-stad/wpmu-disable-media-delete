<?php

declare(strict_types=1);

namespace WpmuDisableMediaDelete\Feedback;

use WpService\Contracts\__;

/**
 * Single source of the translated texts shown when media deletion is blocked.
 */
class DeletionBlockedMessage
{
    public function __construct(
        private __ $wpService,
    ) {}

    public function getTitle(): string
    {
        return $this->wpService->__('Deletion not allowed', 'wpmu-disable-media-delete');
    }

    public function getMessage(): string
    {
        return $this->wpService->__('Media deletion is disabled on this site. Media files may be shared with another environment and must not be removed from here.', 'wpmu-disable-media-delete');
    }
}
