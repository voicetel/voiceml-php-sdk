<?php

declare(strict_types=1);

namespace VoiceML\Model;

/** Round-trip shape for every domain mapping sub-resource. */
final class SipDomainMapping implements Model
{
    public function __construct(
        public readonly ?string $sid,
        public readonly ?string $accountSid,
        public readonly ?string $dateCreated,
        public readonly ?string $dateUpdated,
        public readonly ?string $uri,
        public readonly ?string $friendlyName = null,
        public readonly ?string $domainSid = null,
    ) {
    }

    /** @param array<string,mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            sid: isset($data['sid']) ? (string) $data['sid'] : null,
            accountSid: isset($data['account_sid']) ? (string) $data['account_sid'] : null,
            dateCreated: isset($data['date_created']) ? (string) $data['date_created'] : null,
            dateUpdated: isset($data['date_updated']) ? (string) $data['date_updated'] : null,
            uri: isset($data['uri']) ? (string) $data['uri'] : null,
            friendlyName: isset($data['friendly_name']) ? (string) $data['friendly_name'] : null,
            domainSid: isset($data['domain_sid']) ? (string) $data['domain_sid'] : null,
        );
    }
}
