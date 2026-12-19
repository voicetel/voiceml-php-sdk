<?php

declare(strict_types=1);

namespace VoiceML\Model;

/** A user-defined message delivered to a Voice SDK call leg. */
final class UserDefinedMessage implements Model
{
    public function __construct(
        public readonly string $sid,
        public readonly string $accountSid,
        public readonly string $callSid,
        public readonly string $dateCreated,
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
        );
    }
}
