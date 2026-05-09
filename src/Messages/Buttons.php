<?php

declare(strict_types=1);

namespace AntonBezman\MaxBot\Messages;

/**
 * Button builders (TS {@code core/helpers/buttons.ts}).
 */
final class Buttons
{
    /**
     * @param array<string, mixed> $extra type-specific optional fields
     * @return array<string, mixed>
     */
    public static function callback(string $text, string $payload, array $extra = []): array
    {
        return array_merge([
            'type' => 'callback',
            'text' => $text,
            'payload' => $payload,
        ], $extra);
    }

    /**
     * @return array<string, mixed>
     */
    public static function link(string $text, string $url): array
    {
        return [
            'type' => 'link',
            'text' => $text,
            'url' => $url,
        ];
    }

    /**
     * Requests the user's contact card (phone number via vCard in a follow-up message).
     *
     * @return array<string, mixed>
     */
    public static function requestContact(string $text): array
    {
        return [
            'type' => 'request_contact',
            'text' => $text,
        ];
    }

    /**
     * @param array<string, mixed> $extra
     * @return array<string, mixed>
     */
    public static function requestGeoLocation(string $text, array $extra = []): array
    {
        return array_merge([
            'type' => 'request_geo_location',
            'text' => $text,
        ], $extra);
    }

    /**
     * @param array<string, mixed> $extra
     * @return array<string, mixed>
     */
    public static function chat(string $text, string $chatTitle, array $extra = []): array
    {
        return array_merge([
            'type' => 'chat',
            'text' => $text,
            'chat_title' => $chatTitle,
        ], $extra);
    }
}
