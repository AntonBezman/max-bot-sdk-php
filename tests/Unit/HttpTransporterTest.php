<?php

declare(strict_types=1);

namespace MaxHub\MaxBot\Tests\Unit;

use MaxHub\MaxBot\Config\ClientConfig;
use MaxHub\MaxBot\Client\GuzzleHttpTransporter;
use MaxHub\MaxBot\Exceptions\MaxApiException;
use MaxHub\MaxBot\Http\Api\BotsApi;
use MaxHub\MaxBot\Tests\MockTransporter;
use PHPUnit\Framework\TestCase;

final class HttpTransporterTest extends TestCase
{
    public function test_empty_token_returns_verify_error_payload(): void
    {
        $t = GuzzleHttpTransporter::create(new ClientConfig(''));
        $r = $t->send('me', 'GET');

        self::assertSame(401, $r['status']);
        self::assertSame('verify.token', $r['data']['code']);
    }

    public function test_bots_api_throws_on_api_error(): void
    {
        $mock = new MockTransporter([
            ['status' => 403, 'data' => ['code' => 'forbidden', 'message' => 'Nope']],
        ]);
        $api = new BotsApi($mock);

        $this->expectException(MaxApiException::class);
        $api->getMyInfo();
    }
}
