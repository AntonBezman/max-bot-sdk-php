<?php

declare(strict_types=1);

namespace AntonBezman\MaxBot\Enums;

enum UpdateType: string
{
    case MessageCreated = 'message_created';
    case MessageCallback = 'message_callback';
    case MessageRemoved = 'message_removed';
    case MessageEdited = 'message_edited';
    case BotAdded = 'bot_added';
    case BotRemoved = 'bot_removed';
    case UserAdded = 'user_added';
    case UserRemoved = 'user_removed';
    case BotStarted = 'bot_started';
    case ChatTitleChanged = 'chat_title_changed';
    case MessageConstructionRequest = 'message_construction_request';
    case MessageConstructed = 'message_constructed';
    case MessageChatCreated = 'message_chat_created';
}
