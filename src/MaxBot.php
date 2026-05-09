<?php

declare(strict_types=1);

namespace AntonBezman\MaxBot;

use AntonBezman\MaxBot\Client\GuzzleHttpTransporter;
use AntonBezman\MaxBot\Config\ClientConfig;
use AntonBezman\MaxBot\Http\RawApi;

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
