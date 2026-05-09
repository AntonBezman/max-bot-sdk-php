<?php

declare(strict_types=1);

namespace AntonBezman\MaxBot\Config;

/**
 * Immutable client configuration aligned with the TypeScript SDK defaults.
 */
final readonly class ClientConfig
{
    public const DEFAULT_BASE_URL = 'https://platform-api.max.ru';

    public function __construct(
        public string $accessToken,
        public string $baseUrl = self::DEFAULT_BASE_URL,
    ) {}

    public function withBaseUrl(string $baseUrl): self
    {
        return new self($this->accessToken, $baseUrl);
    }

    public function withAccessToken(string $accessToken): self
    {
        return new self($accessToken, $this->baseUrl);
    }
}
