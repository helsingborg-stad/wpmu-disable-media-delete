<?php

declare(strict_types=1);

namespace WpmuDisableMediaDelete\Feedback;

interface DeletionBlockedFeedbackInterface
{
    /**
     * Inform the user that a deletion attempt was blocked.
     */
    public function notify(): void;
}
