<?php

declare(strict_types=1);

namespace AntonBezman\MaxBot\Entities;

use AntonBezman\MaxBot\Enums\ChatType;

/**
 * Core message model returned by the API.
 */
final readonly class Message
{
    /**
     * @param list<array<string, mixed>>|null $markup
     * @param list<array<string, mixed>>|null $attachments
     * @param array<string, mixed>|null $stat
     */
    public function __construct(
        public ?User $sender,
        public int $recipientChatId,
        public ChatType $recipientChatType,
        public int $timestamp,
        public MessageBody $body,
        public ?LinkedMessage $link = null,
        public ?array $stat = null,
        public ?string $url = null,
        public ?User $constructor = null,
    ) {}

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        $recipient = $data['recipient'];
        if (! is_array($recipient)) {
            throw new \InvalidArgumentException('Message missing recipient');
        }

        $body = $data['body'];
        if (! is_array($body)) {
            throw new \InvalidArgumentException('Message missing body');
        }

        $sender = null;
        if (isset($data['sender']) && is_array($data['sender'])) {
            $sender = User::fromArray($data['sender']);
        }

        $constructor = null;
        if (isset($data['constructor']) && is_array($data['constructor'])) {
            $constructor = User::fromArray($data['constructor']);
        }

        $link = null;
        if (isset($data['link']) && is_array($data['link'])) {
            $link = LinkedMessage::fromArray($data['link']);
        }

        $rChatId = $recipient['chat_id'] ?? null;

        return new self(
            $sender,
            $rChatId !== null ? (int) $rChatId : 0,
            ChatType::from((string) $recipient['chat_type']),
            (int) $data['timestamp'],
            MessageBody::fromArray($body),
            $link,
            isset($data['stat']) && is_array($data['stat']) ? $data['stat'] : null,
            isset($data['url']) ? (string) $data['url'] : null,
            $constructor,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'sender' => $this->sender?->toArray(),
            'recipient' => [
                'chat_id' => $this->recipientChatId,
                'chat_type' => $this->recipientChatType->value,
            ],
            'timestamp' => $this->timestamp,
            'body' => $this->body->toArray(),
            'link' => $this->link?->toArray(),
            'stat' => $this->stat,
            'url' => $this->url,
            'constructor' => $this->constructor?->toArray(),
        ];
    }
}

final readonly class MessageBody
{
    /**
     * @param list<array<string, mixed>>|null $attachments
     * @param list<array<string, mixed>>|null $markup
     */
    public function __construct(
        public string $mid,
        public int $seq,
        public ?string $text,
        public ?array $attachments,
        public ?array $markup,
    ) {}

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        $attachments = $data['attachments'] ?? null;
        $markup = $data['markup'] ?? null;

        return new self(
            (string) $data['mid'],
            (int) $data['seq'],
            isset($data['text']) ? (string) $data['text'] : null,
            is_array($attachments) ? array_values($attachments) : null,
            is_array($markup) ? array_values($markup) : null,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return array_filter([
            'mid' => $this->mid,
            'seq' => $this->seq,
            'text' => $this->text,
            'attachments' => $this->attachments,
            'markup' => $this->markup,
        ], static fn ($v) => $v !== null);
    }
}

final readonly class LinkedMessage
{
    public function __construct(
        public string $type,
        public MessageBody $message,
        public ?User $sender = null,
        public ?int $chatId = null,
    ) {}

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        $m = $data['message'];
        if (! is_array($m)) {
            throw new \InvalidArgumentException('LinkedMessage missing message body');
        }

        $sender = null;
        if (isset($data['sender']) && is_array($data['sender'])) {
            $sender = User::fromArray($data['sender']);
        }

        return new self(
            (string) $data['type'],
            MessageBody::fromArray($m),
            $sender,
            isset($data['chat_id']) ? (int) $data['chat_id'] : null,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return array_filter([
            'type' => $this->type,
            'sender' => $this->sender?->toArray(),
            'chat_id' => $this->chatId,
            'message' => $this->message->toArray(),
        ], static fn ($v) => $v !== null);
    }
}
