<?php

declare(strict_types=1);

namespace AntonBezman\MaxBot\Contracts;

/**
 * Low-level HTTP abstraction used by {@see \AntonBezman\MaxBot\Http\BaseApi}.
 *
 * @phpstan-type PathParams array<string, string|int>
 * @phpstan-type Query array<string, string|int|float|bool|null>
 * @phpstan-type Body array<string, mixed>|null
 */
interface HttpTransporterInterface
{
    /**
     * Execute an API call and return decoded JSON and HTTP status.
     *
     * @param PathParams $pathParams
     * @param Query $query
     * @param Body $body
     * @return array{status: int, data: mixed}
     */
    public function send(
        string $methodTemplate,
        string $httpMethod,
        array $pathParams = [],
        array $query = [],
        ?array $body = null,
    ): array;
}
