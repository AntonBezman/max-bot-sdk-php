<?php

declare(strict_types=1);

namespace AntonBezman\MaxBot\Tests;

use AntonBezman\MaxBot\Contracts\HttpTransporterInterface;

final class MockTransporter implements HttpTransporterInterface
{
    /** @var array<int, array{method: string, http: string, path: array<string, string|int>, query: array<string, mixed>, body: array<string, mixed>|null}> */
    public array $calls = [];

    /**
     * @param array<int, array{status: int, data: mixed}> $queue
     */
    public function __construct(
        private array $queue = [],
    ) {}

    /**
     * @inheritdoc
     */
    public function send(
        string $methodTemplate,
        string $httpMethod,
        array $pathParams = [],
        array $query = [],
        ?array $body = null,
    ): array {
        $this->calls[] = [
            'method' => $methodTemplate,
            'http' => $httpMethod,
            'path' => $pathParams,
            'query' => $query,
            'body' => $body,
        ];

        $next = array_shift($this->queue);
        if ($next === null) {
            return ['status' => 200, 'data' => []];
        }

        return $next;
    }
}
