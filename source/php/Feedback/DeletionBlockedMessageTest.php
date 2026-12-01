<?php

declare(strict_types=1);

namespace WpmuDisableMediaDelete\Feedback;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use WpService\Implementations\FakeWpService;

#[CoversClass(DeletionBlockedMessage::class)]
class DeletionBlockedMessageTest extends TestCase
{
    public function testTitleIsTranslatedWithPluginTextDomain(): void
    {
        $wpService = new FakeWpService(['__' => static fn(string $text) => "translated: {$text}"]);
        $message = new DeletionBlockedMessage($wpService);

        $title = $message->getTitle();

        static::assertStringStartsWith('translated: ', $title);
        static::assertSame('wpmu-disable-media-delete', $wpService->methodCalls['__'][0][1]);
    }

    public function testMessageIsTranslatedWithPluginTextDomain(): void
    {
        $wpService = new FakeWpService(['__' => static fn(string $text) => "translated: {$text}"]);
        $message = new DeletionBlockedMessage($wpService);

        $text = $message->getMessage();

        static::assertStringStartsWith('translated: ', $text);
        static::assertSame('wpmu-disable-media-delete', $wpService->methodCalls['__'][0][1]);
    }
}
