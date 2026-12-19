<?php

declare(strict_types=1);

namespace VoiceML\Model;

/** A Voice SDK user-defined-message subscription on an active call. */
final class UserDefinedMessageSubscription implements Model
{
    public function __construct(
        public readonly string $sid,
        public readonly string $accountSid,
        public readonly string $callSid,
        public readonly string $dateCreated,
        public readonly string $uri,
    ) {
    }

    /** @param array<string,mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            sid: (string) ($data['sid'] ?? ''),
            accountSid: (string) ($data['account_sid'] ?? ''),
            callSid: (string) ($data['call_sid'] ?? ''),
            dateCreated: (string) ($data['date_created'] ?? ''),
            uri: (string) ($data['uri'] ?? ''),
        );
    }
}
