<?php

declare(strict_types=1);

namespace AntonBezman\MaxBot\Updates;

use AntonBezman\MaxBot\Entities\Chat;
use AntonBezman\MaxBot\Entities\Message;
use AntonBezman\MaxBot\Entities\User;
use AntonBezman\MaxBot\Enums\UpdateType;
use AntonBezman\MaxBot\Exceptions\InvalidWebhookPayloadException;

/**
 * Discriminated update DTO with convenience accessors (similar to TS {@code Context} getters).
 *
 * The backing {@see $raw} payload is preserved for forward compatibility when MAX adds fields.
 */
final readonly class IncomingUpdate implements UpdateInterface
{
    /**
     * @param array<string, mixed> $raw Original decoded payload from API/webhook.
     */
    public function __construct(
        public UpdateType $updateType,
        public int $timestamp,
        public array $raw,
    ) {}

    /**
     * @param array<string, mixed> $data
     */
    public static function fromDecodedArray(array $data): self
    {
        $typeStr = $data['update_type'] ?? null;
        if (! is_string($typeStr)) {
            throw new InvalidWebhookPayloadException('Missing string field update_type');
        }

        try {
            $type = UpdateType::from($typeStr);
        } catch (\ValueError $e) {
            throw new InvalidWebhookPayloadException('Unknown update_type: ' . $typeStr, 0, $e);
        }

        if (! isset($data['timestamp'])) {
            throw new InvalidWebhookPayloadException('Missing numeric field timestamp');
        }
        if (! is_numeric($data['timestamp'])) {
            throw new InvalidWebhookPayloadException('Field timestamp must be numeric');
        }

        $ts = (int) $data['timestamp'];

        return new self($type, $ts, $data);
    }

    public function updateType(): UpdateType
    {
        return $this->updateType;
    }

    public function timestamp(): int
    {
        return $this->timestamp;
    }

    public function toArray(): array
    {
        return $this->raw;
    }

    /**
     * Present when the update carries a full {@see Message} (e.g. created, edited, some callbacks).
     */
    public function message(): ?Message
    {
        return match ($this->updateType) {
            UpdateType::MessageCreated,
            UpdateType::MessageEdited => $this->optionalMessage('message'),
            UpdateType::MessageCallback => $this->optionalMessage('message'),
            default => null,
        };
    }

    public function chatId(): ?int
    {
        if (isset($this->raw['chat_id']) && is_numeric($this->raw['chat_id'])) {
            return (int) $this->raw['chat_id'];
        }

        $m = $this->message();
        if ($m !== null) {
            $cid = $m->recipientChatId;

            return $cid !== 0 ? $cid : null;
        }

        if ($this->updateType === UpdateType::MessageChatCreated && isset($this->raw['chat']) && is_array($this->raw['chat'])) {
            return isset($this->raw['chat']['chat_id']) ? (int) $this->raw['chat']['chat_id'] : null;
        }

        return null;
    }

    public function chat(): ?Chat
    {
        if ($this->updateType === UpdateType::MessageChatCreated
            && isset($this->raw['chat']) && is_array($this->raw['chat'])) {
            return Chat::fromArray($this->raw['chat']);
        }

        return null;
    }

    public function messageId(): ?string
    {
        if (isset($this->raw['message_id']) && is_string($this->raw['message_id'])) {
            return $this->raw['message_id'];
        }

        $m = $this->message();

        return $m?->body->mid;
    }

    /**
     * Callback payload for {@see UpdateType::MessageCallback}.
     *
     * @return array{callback_id: string, payload: string|null, user: User, timestamp: int}|null
     */
    public function callback(): ?array
    {
        if ($this->updateType !== UpdateType::MessageCallback) {
            return null;
        }
        $c = $this->raw['callback'] ?? null;
        if (! is_array($c) || ! isset($c['callback_id'], $c['user'])) {
            return null;
        }
        if (! is_array($c['user'])) {
            return null;
        }

        return [
            'callback_id' => (string) $c['callback_id'],
            'payload' => isset($c['payload']) ? (is_string($c['payload']) ? $c['payload'] : null) : null,
            'user' => User::fromArray($c['user']),
            'timestamp' => isset($c['timestamp']) ? (int) $c['timestamp'] : 0,
        ];
    }

    public function user(): ?User
    {
        if (isset($this->raw['user']) && is_array($this->raw['user'])) {
            return User::fromArray($this->raw['user']);
        }

        if ($this->updateType === UpdateType::MessageCallback) {
            $cb = $this->callback();

            return $cb['user'] ?? null;
        }

        if ($this->updateType === UpdateType::MessageCreated) {
            $m = $this->message();

            return $m?->sender;
        }

        return null;
    }

    /**
     * Deep-link / start payload for {@see UpdateType::BotStarted}.
     */
    public function startPayload(): ?string
    {
        if ($this->updateType !== UpdateType::BotStarted) {
            return null;
        }

        $p = $this->raw['payload'] ?? null;

        return is_string($p) ? $p : null;
    }

    /**
     * True when the message contains a {@code contact} attachment.
     */
    public function hasContactAttachment(): bool
    {
        $m = $this->message();
        if ($m === null) {
            return false;
        }
        foreach ($m->body->attachments ?? [] as $a) {
            if (is_array($a) && ($a['type'] ?? null) === 'contact') {
                return true;
            }
        }

        return false;
    }

    /**
     * @param non-empty-string $key
     */
    private function optionalMessage(string $key): ?Message
    {
        $m = $this->raw[$key] ?? null;
        if (! is_array($m)) {
            return null;
        }

        try {
            return Message::fromArray($m);
        } catch (\InvalidArgumentException) {
            return null;
        }
    }
}
