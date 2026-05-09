<?php

declare(strict_types=1);

namespace AntonBezman\MaxBot\Http;

/**
 * Replaces `{placeholder}` segments in API path templates, matching TS {@code buildUrl}.
 *
 * @param array<string, string|int> $pathParams
 */
final class UrlBuilder
{
    public static function expand(string $template, array $pathParams): string
    {
        $url = $template;
        foreach ($pathParams as $key => $value) {
            $url = preg_replace('/\{' . preg_quote((string) $key, '/') . '\}/', (string) $value, $url) ?? $url;
        }

        return $url;
    }
}
