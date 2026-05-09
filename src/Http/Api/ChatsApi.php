<?php

declare(strict_types=1);

namespace AntonBezman\MaxBot\Http\Api;

use AntonBezman\MaxBot\Http\BaseApi;

final class ChatsApi extends BaseApi
{
    /**
     * @param array<string, string|int|float|bool|null> $query
     * @return array<string, mixed>
     */
    public function getAll(array $query = []): array
    {
        return $this->httpGet('chats', [], $query);
    }

    /**
     * @param array<string, string|int> $path
     * @return array<string, mixed>
     */
    public function getById(array $path): array
    {
        return $this->httpGet('chats/{chat_id}', $path);
    }

    /**
     * @param array<string, string> $path
     * @return array<string, mixed>
     */
    public function getByLink(array $path): array
    {
        return $this->httpGet('chats/{chat_link}', $path);
    }

    /**
     * @param array<string, string|int> $path
     * @param array<string, mixed> $body
     * @return array<string, mixed>
     */
    public function edit(array $path, array $body): array
    {
        return $this->httpPatch('chats/{chat_id}', $path, [], $body);
    }

    /**
     * @param array<string, string|int> $path
     * @return array<string, mixed>
     */
    public function getChatMembership(array $path): array
    {
        return $this->httpGet('chats/{chat_id}/members/me', $path);
    }

    /**
     * @param array<string, string|int> $path
     * @return array<string, mixed>
     */
    public function getChatAdmins(array $path): array
    {
        return $this->httpGet('chats/{chat_id}/members/admins', $path);
    }

    /**
     * @param array<string, string|int> $path
     * @param array<string, mixed> $body
     * @return array<string, mixed>
     */
    public function addChatMembers(array $path, array $body): array
    {
        return $this->httpPost('chats/{chat_id}/members', $path, [], $body);
    }

    /**
     * @param array<string, string|int> $path
     * @param array<string, string|int|float|bool|null> $query
     * @return array<string, mixed>
     */
    public function getChatMembers(array $path, array $query = []): array
    {
        return $this->httpGet('chats/{chat_id}/members', $path, $query);
    }

    /**
     * @param array<string, string|int> $path
     * @param array<string, mixed> $body
     * @return array<string, mixed>
     */
    public function removeChatMember(array $path, array $body): array
    {
        return $this->httpDelete('chats/{chat_id}/members', $path, [], $body);
    }

    /**
     * @param array<string, string|int> $path
     * @return array<string, mixed>
     */
    public function getPinnedMessage(array $path): array
    {
        return $this->httpGet('chats/{chat_id}/pin', $path);
    }

    /**
     * @param array<string, string|int> $path
     * @param array<string, mixed> $body
     * @return array<string, mixed>
     */
    public function pinMessage(array $path, array $body): array
    {
        return $this->httpPut('chats/{chat_id}/pin', $path, [], $body);
    }

    /**
     * @param array<string, string|int> $path
     * @return array<string, mixed>
     */
    public function unpinMessage(array $path): array
    {
        return $this->httpDelete('chats/{chat_id}/pin', $path);
    }

    /**
     * @param array<string, string|int> $path
     * @param array<string, mixed> $body
     * @return array<string, mixed>
     */
    public function sendAction(array $path, array $body): array
    {
        return $this->httpPost('chats/{chat_id}/actions', $path, [], $body);
    }

    /**
     * @param array<string, string|int> $path
     * @return array<string, mixed>
     */
    public function leaveChat(array $path): array
    {
        return $this->httpDelete('chats/{chat_id}/members/me', $path);
    }
}
