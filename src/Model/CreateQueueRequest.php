<?php

declare(strict_types=1);

namespace VoiceML\Model;

/**
 * Body for `POST /Queues`. Idempotent on `FriendlyName`.
 *
 * `maxSize` is the maximum number of calls allowed in the queue (1-5000); omitted = 1000 (Twilio's default).
 */
final class CreateQueueRequest extends FormRequest
{
    public function __construct(
        public readonly string $friendlyName,
        public readonly ?int $maxSize = null,
    ) {
    }

    protected static function fieldMap(): array
    {
        return [
            'FriendlyName' => 'friendlyName',
            'MaxSize' => 'maxSize',
        ];
    }
}
