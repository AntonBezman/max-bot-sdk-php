<?php

declare(strict_types=1);

namespace AntonBezman\MaxBot\Client;

use GuzzleHttp\Client;
use GuzzleHttp\ClientInterface;
use JsonException;
use AntonBezman\MaxBot\Config\ClientConfig;
use AntonBezman\MaxBot\Contracts\HttpTransporterInterface;
use AntonBezman\MaxBot\Exceptions\MaxException;
use AntonBezman\MaxBot\Http\UrlBuilder;

/**
 * Guzzle-based {@see HttpTransporterInterface} with Authorization header behavior matching the TS client.
 */
final class GuzzleHttpTransporter implements HttpTransporterInterface
{
    public function __construct(
        private readonly ClientConfig $config,
        private readonly ClientInterface $http,
    ) {}

    public static function create(ClientConfig $config, ?ClientInterface $http = null): self
    {
        $client = $http ?? new Client([
            'base_uri' => rtrim($config->baseUrl, '/') . '/',
            'http_errors' => false,
            'headers' => [
                'Accept' => 'application/json',
            ],
        ]);

        return new self($config, $client);
    }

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
        $token = $this->config->accessToken;
        if ($token === '') {
            return [
                'status' => 401,
                'data' => [
                    'code' => 'verify.token',
                    'message' => 'Empty access_token',
                ],
            ];
        }

        $path = UrlBuilder::expand($methodTemplate, $pathParams);
        $uri = ltrim($path, '/');
        $options = [
            'headers' => [
                'Authorization' => $token,
            ],
        ];

        $filtered = self::filterQuery($query);
        if ($filtered !== []) {
            $options['query'] = $filtered;
        }

        if ($body !== null) {
            $options['headers']['Content-Type'] = 'application/json';
            try {
                $options['body'] = json_encode($body, JSON_THROW_ON_ERROR);
            } catch (JsonException $e) {
                throw new MaxException('Failed to encode request body: ' . $e->getMessage(), 0, $e);
            }
        }

        $response = $this->http->request($httpMethod, $uri, $options);
        $status = $response->getStatusCode();

        if ($status === 401) {
            return [
                'status' => 401,
                'data' => [
                    'code' => 'verify.token',
                    'message' => 'Invalid access_token',
                ],
            ];
        }

        $raw = (string) $response->getBody();
        try {
            /** @var mixed $data */
            $data = $raw === '' ? null : json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            $data = $raw;
        }

        return ['status' => $status, 'data' => $data];
    }

    /**
     * @param array<string, string|int|float|bool|null> $query
     * @return array<string, string>
     */
    private static function filterQuery(array $query): array
    {
        $out = [];
        foreach ($query as $k => $v) {
            if ($v === null || $v === '') {
                continue;
            }
            $out[(string) $k] = is_bool($v) ? ($v ? '1' : '0') : (string) $v;
        }

        return $out;
    }
}
