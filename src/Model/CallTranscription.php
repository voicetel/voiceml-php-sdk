<?php

declare(strict_types=1);

namespace VoiceML\Model;

/**
 * Live per-call transcription. Events stream via StatusCallback.
 */
final class CallTranscription implements Model
{
    public function __construct(
        public readonly ?string $sid,
        public readonly ?string $accountSid,
        public readonly ?string $callSid,
        public readonly string $status,
        public readonly string $apiVersion,
        public readonly ?string $uri,
        public readonly ?string $name = null,
        public readonly ?string $languageCode = null,
        public readonly ?string $transcriptionEngine = null,
        public readonly ?string $dateCreated = null,
        public readonly ?string $dateUpdated = null,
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
            status: (string) ($data['status'] ?? ''),
            apiVersion: (string) ($data['api_version'] ?? ''),
            uri: isset($data['uri']) ? (string) $data['uri'] : null,
            name: isset($data['name']) ? (string) $data['name'] : null,
            languageCode: isset($data['language_code']) ? (string) $data['language_code'] : null,
            transcriptionEngine: isset($data['transcription_engine']) ? (string) $data['transcription_engine'] : null,
            dateCreated: isset($data['date_created']) ? (string) $data['date_created'] : null,
            dateUpdated: isset($data['date_updated']) ? (string) $data['date_updated'] : null,
        );
    }
}
