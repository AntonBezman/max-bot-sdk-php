<?php

declare(strict_types=1);

namespace AntonBezman\MaxBot\Tests\Unit;

use AntonBezman\MaxBot\Entities\Message;
use AntonBezman\MaxBot\Support\ContactAttachmentParser;
use PHPUnit\Framework\TestCase;

final class ContactAttachmentParserTest extends TestCase
{
    public function test_parses_vcf_phone_and_name(): void
    {
        $fixture = dirname(__DIR__) . '/fixtures/contact_message.json';
        $data = json_decode((string) file_get_contents($fixture), true, 512, JSON_THROW_ON_ERROR);
        $message = Message::fromArray($data['message']);

        $c = ContactAttachmentParser::fromMessage($message);

        self::assertNotNull($c);
        self::assertStringContainsString('+15550001', (string) $c->phone);
        self::assertSame('Alice', $c->fullName);
    }
}
