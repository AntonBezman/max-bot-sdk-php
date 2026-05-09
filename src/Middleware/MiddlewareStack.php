<?php

declare(strict_types=1);

namespace AntonBezman\MaxBot\Middleware;

use AntonBezman\MaxBot\Context\BotContext;
use AntonBezman\MaxBot\Updates\IncomingUpdate;

/**
 * Koa-style middleware composer: {@code $handler($update, $ctx, $next)}.
 */
final class MiddlewareStack
{
    /** @var list<callable(IncomingUpdate, BotContext, \Closure): mixed> */
    private array $layers = [];

    /**
     * @param callable(IncomingUpdate, BotContext, \Closure): mixed $middleware
     */
    public function push(callable $middleware): void
    {
        $this->layers[] = $middleware;
    }

    /**
     * @param callable(IncomingUpdate, BotContext): void $core Called when the stack reaches the end.
     */
    public function handle(IncomingUpdate $update, BotContext $ctx, callable $core): void
    {
        $index = 0;
        $layers = $this->layers;

        $next = function () use (&$next, &$index, $layers, $update, $ctx, $core): void {
            if ($index < count($layers)) {
                $mw = $layers[$index];
                ++$index;
                $mw($update, $ctx, $next);

                return;
            }
            $core($update, $ctx);
        };

        $next();
    }
}
