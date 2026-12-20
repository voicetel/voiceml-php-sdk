<?php

declare(strict_types=1);

namespace VoiceML\Model;

/**
 * Body for `POST /Queues/{sid}`. `maxSize` is the maximum number of calls allowed in the queue (1-5000); omitted leaves it unchanged.
 */
final class UpdateQueueRequest extends FormRequest
{
    public function __construct(
        public readonly ?string $friendlyName = null,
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
