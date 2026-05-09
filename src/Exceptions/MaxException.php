<?php

declare(strict_types=1);

namespace MaxHub\MaxBot\Exceptions;

use RuntimeException;
use Throwable;

/**
 * Base exception for all package errors.
 */
class MaxException extends RuntimeException
{
    public function __construct(
        string $message = '',
        int $code = 0,
        ?Throwable $previous = null,
    ) {
        parent::__construct($message, $code, $previous);
    }
}
