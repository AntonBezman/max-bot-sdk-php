<?php

declare(strict_types=1);

namespace AntonBezman\MaxBot\Webhooks;

use AntonBezman\MaxBot\Contracts\WebhookSignatureVerifierInterface;
use Psr\Http\Message\ServerRequestInterface;

/**
 * No-op verifier used until MAX documents webhook signing (see README TODO section).
 */
final class NullWebhookSignatureVerifier implements WebhookSignatureVerifierInterface
{
    public function verify(ServerRequestInterface $request): void
    {
        // Intentionally empty.
    }
}
