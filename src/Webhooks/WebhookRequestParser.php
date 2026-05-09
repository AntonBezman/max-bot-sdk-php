<?php

declare(strict_types=1);

namespace AntonBezman\MaxBot\Webhooks;

use JsonException;
use AntonBezman\MaxBot\Exceptions\InvalidWebhookPayloadException;
use AntonBezman\MaxBot\Updates\IncomingUpdate;
use Psr\Http\Message\ServerRequestInterface;

/**
 * Parses JSON webhook bodies into {@see IncomingUpdate}.
 */
final class WebhookRequestParser
{
    public function parsePsrRequest(ServerRequestInterface $request): IncomingUpdate
    {
        $raw = (string) $request->getBody();
        if ($raw === '') {
            throw new InvalidWebhookPayloadException('Empty webhook body');
        }

        try {
            /** @var array<string, mixed> $decoded */
            $decoded = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $e) {
            throw new InvalidWebhookPayloadException('Invalid JSON in webhook body', 0, $e);
        }

        return IncomingUpdate::fromDecodedArray($decoded);
    }

    /**
     * @param array<string, mixed> $decoded
     */
    public function parseArray(array $decoded): IncomingUpdate
    {
        return IncomingUpdate::fromDecodedArray($decoded);
    }
}
