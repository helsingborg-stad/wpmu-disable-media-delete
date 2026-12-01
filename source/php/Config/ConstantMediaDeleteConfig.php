<?php

declare(strict_types=1);

namespace WpmuDisableMediaDelete\Config;

/**
 * Reads the media delete setting from a PHP constant, typically defined in wp-config.php.
 */
class ConstantMediaDeleteConfig implements MediaDeleteConfigInterface
{
    public const DEFAULT_CONSTANT_NAME = 'WPMU_DISABLE_MEDIA_DELETE';

    public function __construct(
        private string $constantName = self::DEFAULT_CONSTANT_NAME,
    ) {}

    public function isMediaDeleteDisabled(): bool
    {
        return defined($this->constantName) && (bool) constant($this->constantName);
    }
}
