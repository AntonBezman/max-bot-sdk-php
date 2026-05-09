<?php

declare(strict_types=1);

namespace AntonBezman\MaxBot\Messages;

/**
 * Inline keyboard attachment for outgoing messages (TS {@code Keyboard.inlineKeyboard}).
 */
final class InlineKeyboard
{
    /**
     * @param list<list<array<string, mixed>>> $buttons Rows of button objects.
     * @return array<string, mixed>
     */
    public static function make(array $buttons): array
    {
        return [
            'type' => 'inline_keyboard',
            'payload' => ['buttons' => $buttons],
        ];
    }
}
