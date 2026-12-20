<?php

declare(strict_types=1);

namespace VoiceML\Model;

/** A single CIDR-bound entry in an IpAccessControlList — `IP…`. */
final class SipIpAddress implements Model
{
    public function __construct(
        public readonly ?string $sid,
        public readonly ?string $accountSid,
        public readonly ?string $ipAccessControlListSid,
        public readonly ?string $friendlyName,
        public readonly ?string $ipAddress,
        public readonly int $cidrPrefixLength,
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
            ipAccessControlListSid: isset($data['ip_access_control_list_sid']) ? (string) $data['ip_access_control_list_sid'] : null,
            friendlyName: isset($data['friendly_name']) ? (string) $data['friendly_name'] : null,
            ipAddress: isset($data['ip_address']) ? (string) $data['ip_address'] : null,
            cidrPrefixLength: (int) ($data['cidr_prefix_length'] ?? 32),
            dateCreated: isset($data['date_created']) ? (string) $data['date_created'] : null,
            dateUpdated: isset($data['date_updated']) ? (string) $data['date_updated'] : null,
            uri: isset($data['uri']) ? (string) $data['uri'] : null,
        );
    }
}
