<?php

declare(strict_types=1);

namespace AntonBezman\MaxBot\Http\Api;

use AntonBezman\MaxBot\Exceptions\MaxApiException;
use AntonBezman\MaxBot\Http\BaseApi;

/**
 * Messages API with {@code attachment.not.ready} retry semantics from the TS SDK.
 */
final class MessagesApi extends BaseApi
{
    /**
     * @param array<string, string|int|float|bool|null> $query
     * @param array<string, mixed> $body
     * @return array<string, mixed>
     */
    public function send(array $query, array $body): array
    {
        $reserved = [
            'chat_id' => $query['chat_id'] ?? null,
            'user_id' => $query['user_id'] ?? null,
            'disable_link_preview' => $query['disable_link_preview'] ?? null,
        ];

        try {
            return $this->httpPost('messages', [], array_filter(
                $reserved,
                static fn ($v) => $v !== null && $v !== '',
            ), $body);
        } catch (MaxApiException $e) {
            if ($e->errorCode() === 'attachment.not.ready') {
                \usleep(1_000_000);

                return $this->httpPost('messages', [], array_filter(
                    $reserved,
                    static fn ($v) => $v !== null && $v !== '',
                ), $body);
            }
            throw $e;
        }
    }

    /**
     * @param array<string, string|int|float|bool|null> $query
     * @return array<string, mixed>
     */
    public function getMessages(array $query): array
    {
        return $this->httpGet('messages', [], $query);
    }

    /**
     * @param array<string, string|int> $path
     * @return array<string, mixed>
     */
    public function getById(array $path): array
    {
        return $this->httpGet('messages/{message_id}', $path);
    }

    /**
     * @param array<string, string|int|float|bool|null> $query
     * @param array<string, mixed> $body
     * @return array<string, mixed>
     */
    public function edit(array $query, array $body): array
    {
        return $this->httpPut('messages', [], $query, $body);
    }

    /**
     * @param array<string, string|int|float|bool|null> $query
     * @return array<string, mixed>
     */
    public function deleteMessage(array $query): array
    {
        return $this->httpDelete('messages', [], $query, null);
    }

    /**
     * @param array<string, string|int|float|bool|null> $query
     * @param array<string, mixed>|null $body
     * @return array<string, mixed>
     */
    public function answerOnCallback(array $query, ?array $body = null): array
    {
        return $this->httpPost('answers', [], $query, $body);
    }
}
