<?php

declare(strict_types=1);

namespace VoiceML\Model;

/**
 * `POST /Messages/{Sid}/Feedback` response.
 */
final class MessageFeedback implements Model
{
    public function __construct(
        public readonly ?string $accountSid,
        public readonly ?string $messageSid,
        public readonly string $outcome,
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
            accountSid: isset($data['account_sid']) ? (string) $data['account_sid'] : null,
            messageSid: isset($data['message_sid']) ? (string) $data['message_sid'] : null,
            outcome: (string) ($data['outcome'] ?? ''),
            dateCreated: isset($data['date_created']) ? (string) $data['date_created'] : null,
            dateUpdated: isset($data['date_updated']) ? (string) $data['date_updated'] : null,
            uri: isset($data['uri']) ? (string) $data['uri'] : null,
        );
    }
}
