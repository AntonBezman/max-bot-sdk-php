<?php

declare(strict_types=1);

namespace AntonBezman\MaxBot\Upload;

/**
 * TODO(ts-parity): Port the full TS {@code core/helpers/upload.ts} module: Content-Range chunking,
 * multipart fallbacks, image URL shortcut, and timeouts. Until then, use {@see \AntonBezman\MaxBot\Http\RawApi::uploads}
 * with your own HTTP client for large files.
 */
interface FileUploadClientInterface
{
}
