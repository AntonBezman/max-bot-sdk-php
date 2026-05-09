<?php

declare(strict_types=1);

namespace AntonBezman\MaxBot\Support;

use AntonBezman\MaxBot\Entities\Message;
use AntonBezman\MaxBot\Entities\User;
use Sabre\VObject\Reader;

/**
 * Extracts phone / display name from a {@code contact} attachment's {@code vcf_info} field.
 *
 * Mirrors the TypeScript {@code context.ts} vcf dependency behavior.
 */
final class ContactAttachmentParser
{
    /**
     * Structured contact data when parsing succeeds.
     */
    public function __construct(
        public readonly ?string $phone,
        public readonly ?string $fullName,
        public readonly ?User $tamUser,
    ) {}

    public static function fromMessage(Message $message): ?self
    {
        $attachments = $message->body->attachments;
        if ($attachments === null) {
            return null;
        }

        foreach ($attachments as $row) {
            if (! is_array($row)) {
                continue;
            }
            if (($row['type'] ?? null) !== 'contact') {
                continue;
            }
            /** @var array<string, mixed> $payload */
            $payload = is_array($row['payload'] ?? null) ? $row['payload'] : [];

            $tam = null;
            if (isset($payload['tam_info']) && is_array($payload['tam_info'])) {
                $tam = User::fromArray($payload['tam_info']);
            }

            $vcf = isset($payload['vcf_info']) ? (string) $payload['vcf_info'] : '';
            if ($vcf === '') {
                return new self(null, null, $tam);
            }

            try {
                $card = Reader::read($vcf);
                $tel = '';
                if (isset($card->TEL)) {
                    foreach ($card->TEL as $t) {
                        $tel = (string) $t->getValue();
                        break;
                    }
                }
                $fn = isset($card->FN) ? (string) $card->FN->getValue() : '';
            } catch (\Throwable) {
                return new self(null, null, $tam);
            }

            return new self(
                $tel !== '' ? $tel : null,
                $fn !== '' ? $fn : null,
                $tam,
            );
        }

        return null;
    }
}
