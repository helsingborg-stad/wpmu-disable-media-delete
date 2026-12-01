<?php

declare(strict_types=1);

namespace WpmuDisableMediaDelete;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(App::class)]
class AppTest extends TestCase
{
    public function testCanInstantiateApp(): void
    {
        $app = new App();
        $this->assertInstanceOf(App::class, $app);
    }
}
