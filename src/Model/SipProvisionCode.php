<?php

declare(strict_types=1);

namespace VoiceML\Model;

/** Single-use device provisioning activation code minted for one SIP Credential. */
final class SipProvisionCode implements Model
{
    public function __construct(
        public readonly string $sid,
        public readonly string $code,
        public readonly string $expiresAt,
    ) {
    }

    /** @param array<string,mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            sid: (string) ($data['sid'] ?? ''),
            code: (string) ($data['code'] ?? ''),
            expiresAt: (string) ($data['expires_at'] ?? ''),
        );
    }
}
