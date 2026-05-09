<?php

declare(strict_types=1);

namespace AntonBezman\MaxBot\Http\Api;

use AntonBezman\MaxBot\Http\BaseApi;

final class SubscriptionsApi extends BaseApi
{
    /**
     * @param array<string, string|int|float|bool|null> $query
     * @return array<string, mixed>
     */
    public function getUpdates(array $query = []): array
    {
        return $this->httpGet('updates', [], $query);
    }
}
