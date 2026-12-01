<?php

declare(strict_types=1);

namespace WpmuDisableMediaDelete;

interface Hookable
{
    /**
     * Register WordPress actions and filters.
     */
    public function addHooks(): void;
}
