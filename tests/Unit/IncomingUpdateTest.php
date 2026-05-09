<?php

declare(strict_types=1);

namespace AntonBezman\MaxBot\Tests\Unit;

use AntonBezman\MaxBot\Enums\UpdateType;
use AntonBezman\MaxBot\Exceptions\InvalidWebhookPayloadException;
use AntonBezman\MaxBot\Updates\IncomingUpdate;
use PHPUnit\Framework\TestCase;

final class IncomingUpdateTest extends TestCase
{
    public function test_deserializes_message_created(): void
    {
        $fixture = dirname(__DIR__) . '/fixtures/message_created.json';
        $data = json_decode((string) file_get_contents($fixture), true, 512, JSON_THROW_ON_ERROR);

        $u = IncomingUpdate::fromDecodedArray($data);

        self::assertSame(UpdateType::MessageCreated, $u->updateType());
        self::assertSame(1715760000, $u->timestamp());
        self::assertNotNull($u->message());
        self::assertSame('Hello', $u->message()?->body->text);
    }

    public function test_contact_attachment_detected(): void
    {
        $fixture = dirname(__DIR__) . '/fixtures/contact_message.json';
        $data = json_decode((string) file_get_contents($fixture), true, 512, JSON_THROW_ON_ERROR);

        $u = IncomingUpdate::fromDecodedArray($data);

        self::assertTrue($u->hasContactAttachment());
    }

    public function test_invalid_json_type_throws(): void
    {
        $this->expectException(InvalidWebhookPayloadException::class);

        IncomingUpdate::fromDecodedArray(['update_type' => 'message_created']);
    }
}
