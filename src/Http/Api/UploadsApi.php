<?php

declare(strict_types=1);

namespace MaxHub\MaxBot\Http\Api;

use MaxHub\MaxBot\Http\BaseApi;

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
