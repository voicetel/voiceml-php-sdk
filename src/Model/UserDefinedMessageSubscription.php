<?php

declare(strict_types=1);

namespace VoiceML\Model;

/** A Voice SDK user-defined-message subscription on an active call. */
final class UserDefinedMessageSubscription implements Model
{
    public function __construct(
        public readonly ?string $sid,
        public readonly ?string $accountSid,
        public readonly ?string $callSid,
        public readonly ?string $dateCreated,
        public readonly ?string $uri,
    ) {
    }

    /** @param array<string,mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            sid: isset($data['sid']) ? (string) $data['sid'] : null,
            accountSid: isset($data['account_sid']) ? (string) $data['account_sid'] : null,
            callSid: isset($data['call_sid']) ? (string) $data['call_sid'] : null,
            dateCreated: isset($data['date_created']) ? (string) $data['date_created'] : null,
            uri: isset($data['uri']) ? (string) $data['uri'] : null,
        );
    }
}
