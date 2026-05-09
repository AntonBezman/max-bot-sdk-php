<?php

declare(strict_types=1);

namespace AntonBezman\MaxBot\Contracts;

use Psr\Http\Message\ServerRequestInterface;

/**
 * Verifies that an incoming webhook request originated from MAX.
 *
 * The official TypeScript SDK does not implement verification; the MAX webhook signing
 * scheme should be documented by the platform. Implement this interface when the contract is known.
 */
interface WebhookSignatureVerifierInterface
{
    public function verify(ServerRequestInterface $request): void;
}
