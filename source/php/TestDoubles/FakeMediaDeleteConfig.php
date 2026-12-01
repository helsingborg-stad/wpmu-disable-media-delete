<?php

declare(strict_types=1);

namespace WpmuDisableMediaDelete\TestDoubles;

use WpmuDisableMediaDelete\Config\MediaDeleteConfigInterface;

/**
 * Test double with a fixed answer.
 */
class FakeMediaDeleteConfig implements MediaDeleteConfigInterface
{
    public function __construct(
        private bool $isMediaDeleteDisabled,
    ) {}

    public function isMediaDeleteDisabled(): bool
    {
        return $this->isMediaDeleteDisabled;
    }
}
