<?php

declare(strict_types=1);

namespace AntonBezman\MaxBot\Http;

use AntonBezman\MaxBot\Contracts\HttpTransporterInterface;
use AntonBezman\MaxBot\Exceptions\MaxApiException;

/**
 * Mirrors the TypeScript {@code BaseApi}: maps HTTP responses to arrays or throws {@see MaxApiException}.
 */
abstract class BaseApi
{
    public function __construct(
        protected readonly HttpTransporterInterface $transporter,
    ) {}

    /**
     * @param array<string, string|int> $path
     * @param array<string, string|int|float|bool|null> $query
     * @param array<string, mixed>|null $body
     * @return array<string, mixed>
     */
    protected function httpGet(string $method, array $path = [], array $query = []): array
    {
        return $this->call($method, 'GET', $path, $query, null);
    }

    /**
     * @param array<string, string|int> $path
     * @param array<string, string|int|float|bool|null> $query
     * @param array<string, mixed>|null $body
     * @return array<string, mixed>
     */
    protected function httpPost(string $method, array $path = [], array $query = [], ?array $body = null): array
    {
        return $this->call($method, 'POST', $path, $query, $body);
    }

    /**
     * @param array<string, string|int> $path
     * @param array<string, string|int|float|bool|null> $query
     * @param array<string, mixed>|null $body
     * @return array<string, mixed>
     */
    protected function httpPatch(string $method, array $path = [], array $query = [], ?array $body = null): array
    {
        return $this->call($method, 'PATCH', $path, $query, $body);
    }

    /**
     * @param array<string, string|int> $path
     * @param array<string, string|int|float|bool|null> $query
     * @param array<string, mixed>|null $body
     * @return array<string, mixed>
     */
    protected function httpPut(string $method, array $path = [], array $query = [], ?array $body = null): array
    {
        return $this->call($method, 'PUT', $path, $query, $body);
    }

    /**
     * @param array<string, string|int> $path
     * @param array<string, string|int|float|bool|null> $query
     * @param array<string, mixed>|null $body
     * @return array<string, mixed>
     */
    protected function httpDelete(string $method, array $path = [], array $query = [], ?array $body = null): array
    {
        return $this->call($method, 'DELETE', $path, $query, $body);
    }

    /**
     * @param array<string, string|int> $path
     * @param array<string, string|int|float|bool|null> $query
     * @param array<string, mixed>|null $body
     * @return array<string, mixed>
     */
    protected function call(
        string $method,
        string $httpMethod,
        array $path = [],
        array $query = [],
        ?array $body = null,
    ): array {
        $result = $this->transporter->send($method, $httpMethod, $path, $query, $body);
        $status = $result['status'];
        $data = $result['data'];

        if ($status !== 200) {
            if (is_array($data) && isset($data['code'], $data['message'])
                && is_string($data['code']) && is_string($data['message'])) {
                throw new MaxApiException($status, $data['code'], $data['message']);
            }

            throw new MaxApiException(
                $status,
                'http.error',
                is_string($data) ? $data : 'Unexpected API response',
            );
        }

        if (! is_array($data)) {
            throw new MaxApiException($status, 'response.shape', 'Expected JSON object in success response');
        }

        return $data;
    }
}
