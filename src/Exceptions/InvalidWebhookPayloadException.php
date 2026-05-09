<?php

declare(strict_types=1);

namespace AntonBezman\MaxBot\Exceptions;

/**
 * Raised when a webhook body cannot be decoded or does not match the expected update shape.
 */
final class InvalidWebhookPayloadException extends MaxException
{
}
