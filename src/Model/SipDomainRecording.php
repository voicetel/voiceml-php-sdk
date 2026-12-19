<?php

declare(strict_types=1);

namespace VoiceML\Model;

/** Recording policy for outbound calls from a SIP Domain's registered devices. */
final class SipDomainRecording implements Model
{
    public function __construct(
        public readonly string $mode,
        public readonly string $trim,
    ) {
    }

    /** @param array<string,mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            mode: (string) ($data['mode'] ?? ''),
            trim: (string) ($data['trim'] ?? ''),
        );
    }
}
