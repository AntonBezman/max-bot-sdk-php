<?php

declare(strict_types=1);

namespace AntonBezman\MaxBot\Http;

use AntonBezman\MaxBot\Contracts\HttpTransporterInterface;
use AntonBezman\MaxBot\Http\Api\BotsApi;
use AntonBezman\MaxBot\Http\Api\ChatsApi;
use AntonBezman\MaxBot\Http\Api\MessagesApi;
use AntonBezman\MaxBot\Http\Api\SubscriptionsApi;
use AntonBezman\MaxBot\Http\Api\UploadsApi;

/**
 * Facade over module APIs (bots, chats, messages, subscriptions, uploads).
 */
final class RawApi
{
    private ?BotsApi $bots = null;

    private ?ChatsApi $chats = null;

    private ?MessagesApi $messages = null;

    private ?SubscriptionsApi $subscriptions = null;

    private ?UploadsApi $uploads = null;

    public function __construct(
        private readonly HttpTransporterInterface $transporter,
    ) {}

    public function bots(): BotsApi
    {
        return $this->bots ??= new BotsApi($this->transporter);
    }

    public function chats(): ChatsApi
    {
        return $this->chats ??= new ChatsApi($this->transporter);
    }

    public function messages(): MessagesApi
    {
        return $this->messages ??= new MessagesApi($this->transporter);
    }

    public function subscriptions(): SubscriptionsApi
    {
        return $this->subscriptions ??= new SubscriptionsApi($this->transporter);
    }

    public function uploads(): UploadsApi
    {
        return $this->uploads ??= new UploadsApi($this->transporter);
    }
}
