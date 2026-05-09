<?php

declare(strict_types=1);

namespace AntonBezman\MaxBot\Entities;

use AntonBezman\MaxBot\Enums\ChatStatus;
use AntonBezman\MaxBot\Enums\ChatType;

/**
 * Conversation / channel object.
 */
final readonly class Chat
{
    /**
     * @param array<string, mixed>|null $icon
     * @param array<string, int>|null $participants
     */
    public function __construct(
        public int $chatId,
        public ChatType $type,
        public ChatStatus $status,
        public ?string $title,
        public ?array $icon,
        public int $lastEventTime,
        public int $participantsCount,
        public bool $isPublic,
        public ?int $ownerId = null,
        public ?array $participants = null,
        public ?string $link = null,
        public ?string $description = null,
        public ?int $messagesCount = null,
        public ?string $chatMessageId = null,
    ) {}

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        $icon = $data['icon'] ?? null;

        return new self(
            (int) $data['chat_id'],
            ChatType::from((string) $data['type']),
            ChatStatus::from((string) $data['status']),
            isset($data['title']) ? (string) $data['title'] : null,
            is_array($icon) ? $icon : null,
            (int) $data['last_event_time'],
            (int) $data['participants_count'],
            (bool) $data['is_public'],
            isset($data['owner_id']) ? (int) $data['owner_id'] : null,
            isset($data['participants']) && is_array($data['participants']) ? $data['participants'] : null,
            isset($data['link']) ? (string) $data['link'] : null,
            isset($data['description']) ? (string) $data['description'] : null,
            isset($data['messages_count']) ? (int) $data['messages_count'] : null,
            isset($data['chat_message_id']) ? (string) $data['chat_message_id'] : null,
        );
    }
}
