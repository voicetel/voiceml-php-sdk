<?php

declare(strict_types=1);

namespace VoiceML\Model;

/** A single SIP-digest username + password — `CR…`. Password is write-only. */
final class SipCredential implements Model
{
    public function __construct(
        public readonly ?string $sid,
        public readonly ?string $accountSid,
        public readonly ?string $credentialListSid,
        public readonly ?string $username,
        public readonly ?string $dateCreated,
        public readonly ?string $dateUpdated,
        public readonly ?string $uri,
    ) {
    }

    /** @param array<string,mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            sid: isset($data['sid']) ? (string) $data['sid'] : null,
            accountSid: isset($data['account_sid']) ? (string) $data['account_sid'] : null,
            credentialListSid: isset($data['credential_list_sid']) ? (string) $data['credential_list_sid'] : null,
            username: isset($data['username']) ? (string) $data['username'] : null,
            dateCreated: isset($data['date_created']) ? (string) $data['date_created'] : null,
            dateUpdated: isset($data['date_updated']) ? (string) $data['date_updated'] : null,
            uri: isset($data['uri']) ? (string) $data['uri'] : null,
        );
    }
}
