<?php

declare(strict_types=1);

namespace VoiceML\Model;

/**
 * REST companion to the `<Pay>` TwiML verb.
 *
 * The wire response is deliberately minimal — runtime config (charge amount,
 * payment connector, valid card types, etc.) is captured server-side and not
 * echoed back, matching Twilio's documented shape. Tenant BYO is binding: the
 * account must have `pay_enabled = true` AND a `stripe_secret_key` set, or the
 * call fails 403.
 */
final class CallPayment implements Model
{
    public function __construct(
        public readonly ?string $sid,
        public readonly ?string $accountSid,
        public readonly ?string $callSid,
        public readonly string $apiVersion,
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
            callSid: isset($data['call_sid']) ? (string) $data['call_sid'] : null,
            apiVersion: (string) ($data['api_version'] ?? ''),
            dateCreated: isset($data['date_created']) ? (string) $data['date_created'] : null,
            dateUpdated: isset($data['date_updated']) ? (string) $data['date_updated'] : null,
            uri: isset($data['uri']) ? (string) $data['uri'] : null,
        );
    }
}
