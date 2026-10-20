<?php

namespace App\Exceptions;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Thrown when a Gemini model cannot produce usable feedback.
 *
 * The service treats this as "try the next candidate model". It covers both
 * transport problems (timeouts, 429 quota, 5xx capacity errors, 404 for a
 * retired model) and responses that arrived but carried no usable content.
 */
class GeminiUnavailableException extends RuntimeException
{
    public static function fromResponse(Response $response): self
    {
        $status = $response->status();

        $message = $response->json('error.message') ?: $response->body();
        $message = $message !== '' ? $message : 'empty response body';

        return new self(
            "Gemini responded with HTTP {$status}: ".Str::limit((string) $message, 500),
            $status
        );
    }
}
