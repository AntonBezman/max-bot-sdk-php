# antonbezman/max-bot-sdk-php

Production-oriented **PHP 8.3+** SDK for the [MAX](https://max.ru) messenger **Bot HTTP API**, ported from the official TypeScript client (`@maxhub/max-bot-api`). It mirrors the same base URL, authentication model, and endpoint layout while using idiomatic PHP: `readonly` DTOs, enums, PSR‑4 layers, Guzzle, optional **Laravel** integration, and a webhook pipeline with middleware-style composition.

## Architecture overview

| Layer | Responsibility |
|--------|----------------|
| `Client\GuzzleHttpTransporter` | HTTP I/O, `Authorization: <token>` header (same as TS `createClient`), JSON encode/decode |
| `Http\BaseApi` / `Http\Api\*` | REST path templates (`{chat_id}` expansion), maps non-`200` to `MaxApiException` |
| `Http\RawApi` | Lazy module accessors: `bots`, `chats`, `messages`, `subscriptions`, `uploads` |
| `Api` | Ergonomic methods returning entity DTOs where practical (`Message`, `Chat`, `BotInfo`, …) |
| `Updates\IncomingUpdate` | Discriminated update + helpers (`message()`, `callback()`, `chatId()`, …) |
| `Webhooks\*` | PSR‑7 or array JSON parsing, optional signature hook, `UpdateRouter` with `onMessage` / `onCallbackQuery` / `onContactShared` / `onUnknownUpdate` |
| `Context\BotContext` | Handler context (`reply()`, `contact()`, …) |
| `Messages\*` | Inline keyboard + button builders (`request_contact`, callbacks, links) |
| `Polling\LongPolling` | GET `/updates` loop with marker (TS `Polling` equivalent) |

**Design choices**

- **Transport behind `HttpTransporterInterface`** — swap Guzzle for mocks in tests or a custom stack.
- **No hidden facades** — construct `Api` explicitly or use Laravel’s container.
- **Webhook verification is pluggable** — the TS SDK has **no** signing logic; MAX may document headers later. Default is `NullWebhookSignatureVerifier`. Implement `WebhookSignatureVerifierInterface` when the platform publishes an algorithm (`TODO` markers in code).
- **Contact attachments** — vCard text is parsed with **sabre/vobject** (replacing the TS `vcf` package).
- **File uploads (`Upload` in TS)** — large multipart / Content-Range flows are **not** ported 1:1 yet; see `TODO` in repository issues / follow-up PRs.

## Installation

```bash
composer require antonbezman/max-bot-sdk-php
```

Requirements: **PHP ≥ 8.3**, ext-json.

For Laravel apps you also use Laravel’s HTTP stack or container; this package only **suggests** `illuminate/support` (pull it in via `laravel/framework`).

## Quick start (plain PHP)

```php
<?php

use AntonBezman\MaxBot\Config\ClientConfig;
use AntonBezman\MaxBot\MaxBot;
use AntonBezman\MaxBot\Messages\Buttons;
use AntonBezman\MaxBot\Messages\InlineKeyboard;

$config = new ClientConfig(getenv('MAX_BOT_TOKEN'));
$api = MaxBot::api($config);

$me = $api->getMyInfo();

$api->sendMessageToChat(
    chatId: 123,
    text: 'Choose an action',
    extra: [
        'attachments' => [
            InlineKeyboard::make([
                [Buttons::requestContact('Share phone'), Buttons::callback('OK', 'done')],
            ]),
        ],
    ],
);
```

## Webhook lifecycle

1. **HTTP POST** receives a JSON body shaped like a single `Update` object (`update_type`, `timestamp`, …) — same schema as items in GET `/updates`.
2. Optionally **`WebhookSignatureVerifierInterface`** validates trust (implement when MAX documents signing).
3. **`WebhookRequestParser`** decodes JSON → `IncomingUpdate`.
4. **`UpdateRouter::dispatch()`** runs global **middleware** (`use()`), then routes to `onCallbackQuery` / `onMessage` / `onContactShared` / `onUnknownUpdate` depending on payload shape.

### Laravel integration

1. Register the provider (e.g. `config/app.php`):

   ```php
   AntonBezman\MaxBot\Laravel\MaxBotServiceProvider::class,
   ```

2. Publish config:

   ```bash
   php artisan vendor:publish --tag=max-bot-config
   ```

3. Set `.env`:

   ```env
   MAX_BOT_TOKEN=your-token
   MAX_BOT_BASE_URL=https://platform-api.max.ru
   ```

4. Bind your router once (e.g. `AppServiceProvider`):

   ```php
   $this->app->singleton(\AntonBezman\MaxBot\Webhooks\UpdateRouter::class, function ($app) {
       return (new \AntonBezman\MaxBot\Webhooks\UpdateRouter($app->make(\AntonBezman\MaxBot\Api::class)))
           ->onMessage(function ($update, $ctx, $next) {
               $ctx->reply('Hi!');
           });
   });
   ```

5. Use the example controller in `examples/laravel/WebhookController.php.example`.

## Requesting and storing user contact (phone)

MAX uses an **inline keyboard** button with `type: request_contact`. The user taps it; a later `message_created` update may include a **`contact`** attachment with `payload.vcf_info` (vCard). Use `ContactAttachmentParser::fromMessage()` or `$ctx->contact()` inside `onContactShared`.

**Laravel (conceptual)**

```php
use App\Models\UserPhone;
use AntonBezman\MaxBot\Enums\UpdateType;

$router->onContactShared(function ($update, $ctx, $next) {
    $contact = $ctx->contact();
    $user = $ctx->user();

    UserPhone::query()->updateOrCreate(
        ['max_user_id' => $user->userId],
        [
            'phone' => $contact?->phone,
            'full_name' => $contact?->fullName,
            'raw_payload' => $update->toArray(),
        ],
    );

    $ctx->reply('Thank you — saved.');
});
```

## Long polling (bots without webhooks)

```php
use AntonBezman\MaxBot\Enums\UpdateType;
use AntonBezman\MaxBot\MaxBot;
use AntonBezman\MaxBot\Polling\LongPolling;
use AntonBezman\MaxBot\Config\ClientConfig;

$api = MaxBot::api(new ClientConfig(getenv('MAX_BOT_TOKEN')));
$polling = new LongPolling($api, [UpdateType::MessageCreated, UpdateType::MessageCallback]);

$polling->run(function ($update) {
    // handle IncomingUpdate
});
```

## Error handling

- **`AntonBezman\MaxBot\Exceptions\MaxApiException`** — HTTP API error; use `httpStatus()`, `errorCode()`, `description()`.
- **`AntonBezman\MaxBot\Exceptions\InvalidWebhookPayloadException`** — malformed JSON or unknown `update_type` (strict enum); extend `IncomingUpdate` if you need forward compatibility.
- **`AntonBezman\MaxBot\Exceptions\WebhookVerificationException`** — thrown by custom verifiers.

## Testing

```bash
composer install
vendor/bin/phpunit
```

The suite includes transporter and webhook fixture tests (`tests/fixtures`). PHPUnit was not executed in the authoring environment where PHP CLI was unavailable — run locally in CI.

## Migration from TypeScript SDK

| TS | PHP |
|----|-----|
| `createClient` / `RawApi` | `GuzzleHttpTransporter` + `RawApi` |
| `Api` class | `Api` |
| `Bot` + `Composer` | `UpdateRouter` + `MiddlewareStack` + `LongPolling` |
| `Context` | `BotContext` |
| `Keyboard` / `button.*` | `Messages\InlineKeyboard`, `Messages\Buttons` |
| `vcf` npm | `sabre/vobject` |

## Directory layout

```
src/
  Api.php
  MaxBot.php
  Client/
  Config/
  Context/
  Contracts/
  Entities/
  Enums/
  Exceptions/
  Http/
  Laravel/
  Messages/
  Middleware/
  Polling/
  Support/
  Updates/
  Webhooks/
examples/
tests/
config/max-bot.php
```

## License

MIT — see [LICENSE](LICENSE).
