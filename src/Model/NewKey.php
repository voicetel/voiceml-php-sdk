<?php

declare(strict_types=1);

namespace VoiceML\Model;

/** A newly-created API Key, including the secret returned only by creation. */
final class NewKey extends Key
{
    public function __construct(
        string $sid,
        public readonly string $secret,
        ?string $friendlyName = null,
        ?string $dateCreated = null,
        ?string $dateUpdated = null,
    ) {
        parent::__construct($sid, $friendlyName, $dateCreated, $dateUpdated);
    }

    /** @param array<string,mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            sid: (string) ($data['sid'] ?? ''),
            secret: (string) ($data['secret'] ?? ''),
            friendlyName: isset($data['friendly_name']) ? (string) $data['friendly_name'] : null,
            dateCreated: isset($data['date_created']) ? (string) $data['date_created'] : null,
            dateUpdated: isset($data['date_updated']) ? (string) $data['date_updated'] : null,
        );
    }
}
