<?php

declare(strict_types=1);

namespace VoiceML\Model;

/** Channel-specific data attached to a Conversation Message. */
final class ConversationsV1ConversationMessageChannelMetadata implements Model
{
    /** @param array<string,mixed>|null $data */
    public function __construct(
        public readonly ?string $conversationSid,
        public readonly ?string $messageSid,
        public readonly ?string $type,
        public readonly ?array $data,
        public readonly ?string $url,
    ) {
    }

    /** @param array<string,mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            conversationSid: isset($data['conversation_sid']) ? (string) $data['conversation_sid'] : null,
            messageSid: isset($data['message_sid']) ? (string) $data['message_sid'] : null,
            type: isset($data['type']) ? (string) $data['type'] : null,
            data: isset($data['data']) && is_array($data['data']) ? $data['data'] : null,
            url: isset($data['url']) ? (string) $data['url'] : null,
        );
    }
}
