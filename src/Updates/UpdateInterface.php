<?php

declare(strict_types=1);

namespace AntonBezman\MaxBot\Updates;

use AntonBezman\MaxBot\Enums\UpdateType;

/**
 * Discriminated update payload delivered by webhooks or GET /updates.
 */
interface UpdateInterface
{
    public function updateType(): UpdateType;

    public function timestamp(): int;

    /**
     * Normalized associative array (suitable for logging or re-encoding).
     *
     * @return array<string, mixed>
     */
    public function toArray(): array;
}
