<?php

declare(strict_types=1);

namespace MaxHub\MaxBot\Context;

use LogicException;
use MaxHub\MaxBot\Api;
use MaxHub\MaxBot\Entities\BotInfo;
use MaxHub\MaxBot\Entities\Chat;
use MaxHub\MaxBot\Entities\Message;
use MaxHub\MaxBot\Entities\User;
use MaxHub\MaxBot\Support\ContactAttachmentParser;
use MaxHub\MaxBot\Updates\IncomingUpdate;

/**
 * Laravel-friendly context passed into handlers (subset of TS {@code Context} helpers).
 */
final class BotContext
{
    /** @var array<int, mixed>|null */
    public ?array $match = null;

    public function __construct(
        private readonly IncomingUpdate $update,
        private readonly Api $api,
        private readonly ?BotInfo $botInfo = null,
    ) {}

    public function update(): IncomingUpdate
    {
        return $this->update;
    }

    public function api(): Api
    {
        return $this->api;
    }

    public function myUserId(): ?int
    {
        if ($this->botInfo instanceof BotInfo) {
            return $this->botInfo->user->userId;
        }

        return null;
    }

    public function message(): ?Message
    {
        return $this->update->message();
    }

    public function chatId(): ?int
    {
        return $this->update->chatId();
    }

    public function chat(): ?Chat
    {
        return $this->update->chat();
    }

    public function user(): ?User
    {
        return $this->update->user();
    }

    /**
     * @return array{callback_id: string, payload: string|null, user: User, timestamp: int}|null
     */
    public function callback(): ?array
    {
        return $this->update->callback();
    }

    public function contact(): ?ContactAttachmentParser
    {
        $m = $this->message();

        return $m !== null ? ContactAttachmentParser::fromMessage($m) : null;
    }

    /**
     * Reply in the current chat when {@see chatId} is known.
     *
     * @param array<string, mixed> $extra forwarded to {@see Api::sendMessageToChat}
     */
    public function reply(string $text, array $extra = []): Message
    {
        $chatId = $this->chatId();
        if ($chatId === null) {
            throw new LogicException('reply() requires a resolvable chat_id on this update');
        }

        return $this->api->sendMessageToChat($chatId, $text, $extra);
    }
}
