<?php

declare(strict_types=1);

use AntonBezman\MaxBot\Config\ClientConfig;

return [
    /*
    |--------------------------------------------------------------------------
    | Bot access token
    |--------------------------------------------------------------------------
    |
    | Issued by the MAX platform for your bot. Maps to Authorization on API calls
    | (same as the TypeScript client).
    |
    */
    'token' => env('MAX_BOT_TOKEN', ''),

    /*
    |--------------------------------------------------------------------------
    | API base URL
    |--------------------------------------------------------------------------
    */
    'base_url' => env('MAX_BOT_BASE_URL', ClientConfig::DEFAULT_BASE_URL),

    /*
    |--------------------------------------------------------------------------
    | Webhook verification
    |--------------------------------------------------------------------------
    |
    | TODO(max-platform): Document official signature header(s) and algorithm.
    | Until then, bind NullWebhookSignatureVerifier or a custom implementation.
    |
    */
    'webhook_secret' => env('MAX_BOT_WEBHOOK_SECRET', null),
];
