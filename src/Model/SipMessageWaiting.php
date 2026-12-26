<?php

declare(strict_types=1);

namespace VoiceML\Model;

/** A SIP Domain user's voicemail message-waiting counts (VoiceML extension #833). */
final class SipMessageWaiting implements Model
{
    public function __construct(
        public readonly string $accountSid,
        public readonly string $domainSid,
        public readonly string $username,
        public readonly int $newMessages,
        public readonly int $oldMessages,
        public readonly bool $messagesWaiting,
        public readonly string $dateUpdated,
        public readonly string $uri,
    ) {
    }

    /** @param array<string,mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            accountSid: (string) ($data['account_sid'] ?? ''),
            domainSid: (string) ($data['domain_sid'] ?? ''),
            username: (string) ($data['username'] ?? ''),
            newMessages: (int) ($data['new_messages'] ?? 0),
            oldMessages: (int) ($data['old_messages'] ?? 0),
            messagesWaiting: (bool) ($data['messages_waiting'] ?? false),
            dateUpdated: (string) ($data['date_updated'] ?? ''),
            uri: (string) ($data['uri'] ?? ''),
        );
    }
}
