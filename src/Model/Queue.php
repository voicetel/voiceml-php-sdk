<?php

declare(strict_types=1);

namespace VoiceML\Model;

final class Queue implements Model
{
    public function __construct(
        public readonly ?string $sid,
        public readonly ?string $accountSid,
        public readonly ?string $friendlyName,
        public readonly int $currentSize,
        public readonly int $maxSize,
        public readonly int $averageWaitTime,
        public readonly ?string $dateCreated,
        public readonly ?string $dateUpdated,
        public readonly ?string $uri,
    ) {
    }

    /**
     * @param array<string,mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            sid: isset($data['sid']) ? (string) $data['sid'] : null,
            accountSid: isset($data['account_sid']) ? (string) $data['account_sid'] : null,
            friendlyName: isset($data['friendly_name']) ? (string) $data['friendly_name'] : null,
            currentSize: (int) ($data['current_size'] ?? 0),
            maxSize: (int) ($data['max_size'] ?? 0),
            averageWaitTime: (int) ($data['average_wait_time'] ?? 0),
            dateCreated: isset($data['date_created']) ? (string) $data['date_created'] : null,
            dateUpdated: isset($data['date_updated']) ? (string) $data['date_updated'] : null,
            uri: isset($data['uri']) ? (string) $data['uri'] : null,
        );
    }
}
