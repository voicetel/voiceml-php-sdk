<?php

declare(strict_types=1);

namespace VoiceML\Model;

/**
 * Response of `POST /OutgoingCallerIds` — the verification-call handshake:
 * the API dials `phoneNumber` and the caller reads back `validationCode`.
 */
final class ValidationRequest implements Model
{
    public function __construct(
        public readonly ?string $accountSid,
        public readonly ?string $phoneNumber,
        public readonly ?string $friendlyName,
        public readonly ?string $validationCode,
        public readonly ?string $callSid,
    ) {
    }

    /**
     * @param array<string,mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            accountSid: isset($data['account_sid']) ? (string) $data['account_sid'] : null,
            phoneNumber: isset($data['phone_number']) ? (string) $data['phone_number'] : null,
            friendlyName: isset($data['friendly_name']) ? (string) $data['friendly_name'] : null,
            validationCode: isset($data['validation_code']) ? (string) $data['validation_code'] : null,
            callSid: isset($data['call_sid']) ? (string) $data['call_sid'] : null,
        );
    }
}
