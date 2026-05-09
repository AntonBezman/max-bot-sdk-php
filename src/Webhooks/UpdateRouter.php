<?php

declare(strict_types=1);

namespace AntonBezman\MaxBot\Webhooks;

use AntonBezman\MaxBot\Api;
use AntonBezman\MaxBot\Context\BotContext;
use AntonBezman\MaxBot\Entities\BotInfo;
use AntonBezman\MaxBot\Enums\UpdateType;
use AntonBezman\MaxBot\Middleware\MiddlewareStack;
use AntonBezman\MaxBot\Updates\IncomingUpdate;

/**
 * Opinionated routing layer: register handlers per update kind (middleware-style composition).
 */
final class UpdateRouter
{
    private MiddlewareStack $global;

    /** @var list<callable(IncomingUpdate, BotContext, \Closure): mixed> */
    private array $onMessage = [];

    /** @var list<callable(IncomingUpdate, BotContext, \Closure): mixed> */
    private array $onCallbackQuery = [];

    /** @var list<callable(IncomingUpdate, BotContext, \Closure): mixed> */
    private array $onContactShared = [];

    /** @var list<callable(IncomingUpdate, BotContext, \Closure): mixed> */
    private array $onUnknownUpdate = [];

    public function __construct(
        private readonly Api $api,
    ) {
        $this->global = new MiddlewareStack();
    }

    /**
     * Global middleware run for every update (innermost dispatches to typed handlers).
     *
     * @param callable(IncomingUpdate, BotContext, \Closure): mixed $middleware
     */
    public function use(callable $middleware): self
    {
        $this->global->push($middleware);

        return $this;
    }

    /**
     * @param callable(IncomingUpdate, BotContext, \Closure): mixed $handler
     */
    public function onMessage(callable $handler): self
    {
        $this->onMessage[] = $handler;

        return $this;
    }

    /**
     * @param callable(IncomingUpdate, BotContext, \Closure): mixed $handler
     */
    public function onCallbackQuery(callable $handler): self
    {
        $this->onCallbackQuery[] = $handler;

        return $this;
    }

    /**
     * Fires when a message contains a {@code type: contact} attachment.
     *
     * @param callable(IncomingUpdate, BotContext, \Closure): mixed $handler
     */
    public function onContactShared(callable $handler): self
    {
        $this->onContactShared[] = $handler;

        return $this;
    }

    /**
     * Fires when no earlier handler consumed the update ({@code $next} not called).
     *
     * @param callable(IncomingUpdate, BotContext, \Closure): mixed $handler
     */
    public function onUnknownUpdate(callable $handler): self
    {
        $this->onUnknownUpdate[] = $handler;

        return $this;
    }

    public function dispatch(IncomingUpdate $update, ?BotInfo $botInfo = null): void
    {
        $ctx = new BotContext($update, $this->api, $botInfo);

        $core = function (IncomingUpdate $u, BotContext $c): void {
            if ($u->callback() !== null) {
                $this->runChain($this->onCallbackQuery, $u, $c);

                return;
            }

            if ($u->updateType === UpdateType::MessageCreated && $u->message() !== null) {
                if ($u->hasContactAttachment()) {
                    $this->runChain($this->onContactShared, $u, $c);
                }
                $this->runChain($this->onMessage, $u, $c);

                return;
            }

            if (in_array($u->updateType, [UpdateType::MessageEdited], true) && $u->message() !== null) {
                $this->runChain($this->onMessage, $u, $c);

                return;
            }

            $this->runChain($this->onUnknownUpdate, $u, $c);
        };

        $this->global->handle($update, $ctx, $core);
    }

    /**
     * @param list<callable(IncomingUpdate, BotContext, \Closure): mixed> $chain
     */
    private function runChain(array $chain, IncomingUpdate $u, BotContext $ctx): void
    {
        $index = 0;
        $next = null;
        $next = function () use (&$next, &$index, $chain, $u, $ctx): void {
            if (! isset($chain[$index])) {
                return;
            }
            $handler = $chain[$index];
            ++$index;
            $handler($u, $ctx, $next);
        };

        $next();
    }
}
