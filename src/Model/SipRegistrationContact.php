<?php

declare(strict_types=1);

namespace VoiceML\Model;

/**
 * One registered contact of a {@see SipRegistration} AOR.
 */
final class SipRegistrationContact implements Model
{
    public function __construct(
        public readonly string $contact,
        public readonly bool $registered,
        public readonly ?string $expiresAt = null,
        public readonly ?string $received = null,
        public readonly ?string $socket = null,
        public readonly ?string $userAgent = null,
    ) {
    }

    /**
     * @param array<string,mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            contact: (string) ($data['contact'] ?? ''),
            registered: (bool) ($data['registered'] ?? false),
            expiresAt: isset($data['expires_at']) ? (string) $data['expires_at'] : null,
            received: isset($data['received']) ? (string) $data['received'] : null,
            socket: isset($data['socket']) ? (string) $data['socket'] : null,
            userAgent: isset($data['user_agent']) ? (string) $data['user_agent'] : null,
        );
    }
}
