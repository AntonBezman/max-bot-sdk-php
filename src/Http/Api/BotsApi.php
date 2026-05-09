<?php

declare(strict_types=1);

namespace AntonBezman\MaxBot\Http\Api;

use AntonBezman\MaxBot\Http\BaseApi;

final class BotsApi extends BaseApi
{
    /**
     * @return array<string, mixed>
     */
    public function getMyInfo(): array
    {
        return $this->httpGet('me');
    }

    /**
     * @param array<string, mixed> $body
     * @return array<string, mixed>
     */
    public function editMyInfo(array $body): array
    {
        return $this->httpPatch('me', [], [], $body);
    }
}
