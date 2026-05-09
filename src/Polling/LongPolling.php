<?php

declare(strict_types=1);

namespace AntonBezman\MaxBot\Polling;

use AntonBezman\MaxBot\Api;
use AntonBezman\MaxBot\Enums\UpdateType;
use AntonBezman\MaxBot\Exceptions\MaxApiException;
use AntonBezman\MaxBot\Updates\IncomingUpdate;

/**
 * Long polling loop over {@see Api::getUpdates}, equivalent to TS {@code Polling} class.
 */
final class LongPolling
{
    private const RETRY_MS = 5_000;

    private int|string|null $marker = null;

    private bool $stopped = false;

    /** @var list<UpdateType|string> */
    private array $allowedTypes;

    /**
     * @param list<UpdateType|string> $allowedUpdates
     */
    public function __construct(
        private readonly Api $api,
        array $allowedUpdates = [],
    ) {
        $this->allowedTypes = array_values($allowedUpdates);
    }

    /**
     * @param callable(IncomingUpdate): void $handleUpdate
     */
    public function run(callable $handleUpdate): void
    {
        while (! $this->stopped) {
            try {
                $types = $this->allowedTypes;
                $extra = ['marker' => $this->marker];
                $res = $this->api->getUpdates($types, $extra);
                $this->marker = $res['marker'];
                foreach ($res['updates'] as $u) {
                    $handleUpdate(IncomingUpdate::fromDecodedArray($u));
                }
            } catch (MaxApiException $e) {
                if ($e->httpStatus() === 429 || $e->httpStatus() >= 500) {
                    $this->sleepMs(self::RETRY_MS);

                    continue;
                }
                throw $e;
            } catch (\Throwable $e) {
                // Network layer may throw generic exceptions when using Guzzle.
                $this->sleepMs(self::RETRY_MS);
            }
        }
    }

    public function stop(): void
    {
        $this->stopped = true;
    }

    private function sleepMs(int $ms): void
    {
        \usleep($ms * 1000);
    }
}
