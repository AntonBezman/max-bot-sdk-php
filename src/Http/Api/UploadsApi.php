<?php

declare(strict_types=1);

namespace AntonBezman\MaxBot\Http\Api;

use AntonBezman\MaxBot\Http\BaseApi;

final class UploadsApi extends BaseApi
{
    /**
     * @param array<string, string|int|float|bool|null> $query
     * @return array<string, mixed>
     */
    public function getUploadUrl(array $query): array
    {
        return $this->httpPost('uploads', [], $query, null);
    }
}
