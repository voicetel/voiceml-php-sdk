<?php

declare(strict_types=1);

namespace VoiceML\Model;

/**
 * A media resource attached to a message (`/Messages/{sid}/Media`).
 */
final class MessageMedia implements Model
{
    public function __construct(
        public readonly ?string $sid,
        public readonly ?string $accountSid,
        public readonly ?string $parentSid,
        public readonly ?string $contentType,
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
            parentSid: isset($data['parent_sid']) ? (string) $data['parent_sid'] : null,
            contentType: isset($data['content_type']) ? (string) $data['content_type'] : null,
            dateCreated: isset($data['date_created']) ? (string) $data['date_created'] : null,
            dateUpdated: isset($data['date_updated']) ? (string) $data['date_updated'] : null,
            uri: isset($data['uri']) ? (string) $data['uri'] : null,
        );
    }
}
