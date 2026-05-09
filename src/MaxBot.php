<?php

declare(strict_types=1);

namespace MaxHub\MaxBot;

use MaxHub\MaxBot\Client\GuzzleHttpTransporter;
use MaxHub\MaxBot\Config\ClientConfig;
use MaxHub\MaxBot\Http\RawApi;

/**
 * Composition root for creating a configured {@see Api} instance.
 */
final class MaxBot
{
    public static function api(ClientConfig $config): Api
    {
        return new Api(new RawApi(GuzzleHttpTransporter::create($config)));
    }
}
