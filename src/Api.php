<?php

declare(strict_types=1);

namespace AntonBezman\MaxBot;

use AntonBezman\MaxBot\Entities\BotInfo;
use AntonBezman\MaxBot\Entities\Chat;
use AntonBezman\MaxBot\Entities\Message;
use AntonBezman\MaxBot\Enums\SenderAction;
use AntonBezman\MaxBot\Enums\UpdateType;
use AntonBezman\MaxBot\Http\RawApi;

/**
 * High-level API mirroring the TypeScript {@code Api} class.
 */
final class Api
{
    public function __construct(
        private readonly RawApi $raw,
    ) {}

    public function raw(): RawApi
    {
        return $this->raw;
    }

    public function getMyInfo(): BotInfo
    {
        $data = $this->raw->bots()->getMyInfo();

        return BotInfo::fromArray($data);
    }

    /**
     * @param array<string, mixed> $extra
     */
    public function editMyInfo(array $extra): BotInfo
    {
        $data = $this->raw->bots()->editMyInfo($extra);

        return BotInfo::fromArray($data);
    }

    /**
     * @param list<array{name: string, description?: string|null}> $commands
     */
    public function setMyCommands(array $commands): BotInfo
    {
        return $this->editMyInfo(['commands' => $commands]);
    }

    public function deleteMyCommands(): BotInfo
    {
        return $this->editMyInfo(['commands' => []]);
    }

    /**
     * @param array<string, mixed> $extra
     * @return array{chats: list<Chat>, marker: int|null}
     */
    public function getAllChats(array $extra = []): array
    {
        $data = $this->raw->chats()->getAll($extra);
        $chats = [];
        foreach ($data['chats'] ?? [] as $row) {
            if (is_array($row)) {
                $chats[] = Chat::fromArray($row);
            }
        }

        return [
            'chats' => $chats,
            'marker' => isset($data['marker']) && (is_int($data['marker']) || $data['marker'] === null)
                ? $data['marker'] : null,
        ];
    }

    public function getChat(int $id): Chat
    {
        $data = $this->raw->chats()->getById(['chat_id' => $id]);

        return Chat::fromArray($data);
    }

    public function getChatByLink(string $link): Chat
    {
        $data = $this->raw->chats()->getByLink(['chat_link' => $link]);

        return Chat::fromArray($data);
    }

    /**
     * @param array<string, mixed> $extra
     */
    public function editChatInfo(int $chatId, array $extra): Chat
    {
        $data = $this->raw->chats()->edit(['chat_id' => $chatId], $extra);

        return Chat::fromArray($data);
    }

    /**
     * @param array<string, mixed> $extra
     */
    public function sendMessageToChat(int $chatId, string $text, array $extra = []): Message
    {
        $body = array_merge(['text' => $text], $extra);
        $data = $this->raw->messages()->send(
            ['chat_id' => $chatId],
            $body,
        );

        return Message::fromArray($data['message']);
    }

    /**
     * @param array<string, mixed> $extra
     */
    public function sendMessageToUser(int $userId, string $text, array $extra = []): Message
    {
        $body = array_merge(['text' => $text], $extra);
        $data = $this->raw->messages()->send(
            ['user_id' => $userId],
            $body,
        );

        return Message::fromArray($data['message']);
    }

    /**
     * @param array<string, mixed> $extra
     * @return list<Message>
     */
    public function getMessages(int $chatId, array $extra = []): array
    {
        $messageIds = $extra['message_ids'] ?? null;
        $query = $extra;
        if (is_array($messageIds)) {
            $query['message_ids'] = implode(',', $messageIds);
        }
        $query['chat_id'] = $chatId;

        $data = $this->raw->messages()->getMessages($query);
        $out = [];
        foreach ($data['messages'] ?? [] as $m) {
            if (is_array($m)) {
                $out[] = Message::fromArray($m);
            }
        }

        return $out;
    }

    public function getMessage(string $id): Message
    {
        $data = $this->raw->messages()->getById(['message_id' => $id]);

        return Message::fromArray($data);
    }

    /**
     * @param array<string, mixed> $extra
     * @return array<string, mixed>
     */
    public function editMessage(string $messageId, array $extra = []): array
    {
        return $this->raw->messages()->edit(['message_id' => $messageId], $extra);
    }

    /**
     * @param array<string, mixed> $extra
     * @return array<string, mixed>
     */
    public function deleteMessage(string $messageId, array $extra = []): array
    {
        $q = array_merge(['message_id' => $messageId], $extra);

        return $this->raw->messages()->deleteMessage($q);
    }

    /**
     * @param array<string, mixed> $extra
     * @return array<string, mixed>
     */
    public function answerOnCallback(string $callbackId, array $extra = []): array
    {
        return $this->raw->messages()->answerOnCallback(['callback_id' => $callbackId], $extra);
    }

    /**
     * @return array<string, mixed>
     */
    public function getChatMembership(int $chatId): array
    {
        return $this->raw->chats()->getChatMembership(['chat_id' => $chatId]);
    }

    /**
     * @return array<string, mixed>
     */
    public function getChatAdmins(int $chatId): array
    {
        return $this->raw->chats()->getChatAdmins(['chat_id' => $chatId]);
    }

    /**
     * @param list<int> $userIds
     * @return array<string, mixed>
     */
    public function addChatMembers(int $chatId, array $userIds): array
    {
        return $this->raw->chats()->addChatMembers(
            ['chat_id' => $chatId],
            ['user_ids' => $userIds],
        );
    }

    /**
     * @param array<string, mixed> $extra
     * @return array<string, mixed>
     */
    public function getChatMembers(int $chatId, array $extra = []): array
    {
        $userIds = $extra['user_ids'] ?? null;
        $query = $extra;
        if (is_array($userIds)) {
            $query['user_ids'] = implode(',', $userIds);
        }

        return $this->raw->chats()->getChatMembers(['chat_id' => $chatId], $query);
    }

    /**
     * @param array<string, mixed> $body
     * @return array<string, mixed>
     */
    public function removeChatMember(int $chatId, array $body): array
    {
        return $this->raw->chats()->removeChatMember(['chat_id' => $chatId], $body);
    }

    /**
     * @param list<UpdateType|string>|UpdateType|string $types
     * @param array<string, mixed> $extra
     * @return array{updates: list<array<string, mixed>>, marker: int}
     */
    public function getUpdates(array|string|UpdateType $types = [], array $extra = []): array
    {
        $query = $extra;
        if ($types !== [] && $types !== '') {
            $query['types'] = self::normalizeTypes($types);
        }

        $data = $this->raw->subscriptions()->getUpdates($query);
        $updates = [];
        foreach ($data['updates'] ?? [] as $u) {
            if (is_array($u)) {
                $updates[] = $u;
            }
        }

        return [
            'updates' => $updates,
            'marker' => (int) ($data['marker'] ?? 0),
        ];
    }

    public function getPinnedMessage(int $chatId): ?Message
    {
        $data = $this->raw->chats()->getPinnedMessage(['chat_id' => $chatId]);
        $m = $data['message'] ?? null;
        if ($m === null || ! is_array($m)) {
            return null;
        }

        return Message::fromArray($m);
    }

    /**
     * @param array<string, mixed> $extra
     * @return array<string, mixed>
     */
    public function pinMessage(int $chatId, string $messageId, array $extra = []): array
    {
        return $this->raw->chats()->pinMessage(
            ['chat_id' => $chatId],
            array_merge(['message_id' => $messageId], $extra),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function unpinMessage(int $chatId): array
    {
        return $this->raw->chats()->unpinMessage(['chat_id' => $chatId]);
    }

    /**
     * @return array<string, mixed>
     */
    public function sendAction(int $chatId, SenderAction|string $action): array
    {
        $a = $action instanceof SenderAction ? $action->value : $action;

        return $this->raw->chats()->sendAction(
            ['chat_id' => $chatId],
            ['action' => $a],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function leaveChat(int $chatId): array
    {
        return $this->raw->chats()->leaveChat(['chat_id' => $chatId]);
    }

    /**
     * @param list<UpdateType|string>|UpdateType|string $types
     */
    private static function normalizeTypes(array|string|UpdateType $types): string
    {
        if (is_string($types)) {
            return $types;
        }
        if ($types instanceof UpdateType) {
            return $types->value;
        }
        $parts = [];
        foreach ($types as $t) {
            $parts[] = $t instanceof UpdateType ? $t->value : (string) $t;
        }

        return implode(',', $parts);
    }
}
