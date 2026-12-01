<?php

declare(strict_types=1);

namespace WpmuDisableMediaDelete\Config;

interface MediaDeleteConfigInterface
{
    /**
     * Whether deletion of media (attachments) should be prevented.
     */
    public function isMediaDeleteDisabled(): bool;
}
