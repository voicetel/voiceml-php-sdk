<?php

declare(strict_types=1);

namespace VoiceML\Model;

final class QueueMember implements Model
{
    public function __construct(
        public readonly ?string $callSid,
        public readonly ?string $queueSid,
        public readonly string $accountSid,
        public readonly ?string $dateEnqueued,
        public readonly int $waitTime,
        public readonly int $position,
        public readonly ?string $uri,
    ) {
    }

    /**
     * @param array<string,mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            callSid: isset($data['call_sid']) ? (string) $data['call_sid'] : null,
            queueSid: isset($data['queue_sid']) ? (string) $data['queue_sid'] : null,
            accountSid: (string) ($data['account_sid'] ?? ''),
            dateEnqueued: isset($data['date_enqueued']) ? (string) $data['date_enqueued'] : null,
            waitTime: (int) ($data['wait_time'] ?? 0),
            position: (int) ($data['position'] ?? 0),
            uri: isset($data['uri']) ? (string) $data['uri'] : null,
        );
    }
}
