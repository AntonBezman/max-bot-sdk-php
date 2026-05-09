<?php

declare(strict_types=1);

namespace AntonBezman\MaxBot\Exceptions;

/**
 * Thrown when the MAX HTTP API returns a non-success status or malformed error payload.
 */
final class MaxApiException extends MaxException
{
    public function __construct(
        private readonly int $httpStatus,
        private readonly string $errorCode,
        private readonly string $errorMessage,
    ) {
        parent::__construct(
            sprintf('%d: %s', $httpStatus, $errorMessage),
            $httpStatus,
        );
    }

    public function httpStatus(): int
    {
        return $this->httpStatus;
    }

    /**
     * Machine-readable error code from the API (e.g. verify.token).
     */
    public function errorCode(): string
    {
        return $this->errorCode;
    }

    public function description(): string
    {
        return $this->errorMessage;
    }
}
