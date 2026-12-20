<?php

declare(strict_types=1);

namespace VoiceML\Model;

/**
 * An account- or recording-scoped Transcription resource
 * (`/Transcriptions`, `/Recordings/{sid}/Transcriptions`).
 *
 * Distinct from the call-scoped live transcription ({@see CallTranscription}).
 */
final class Transcription implements Model
{
    public function __construct(
        public readonly ?string $sid,
        public readonly ?string $accountSid,
        public readonly string $status,
        public readonly ?string $recordingSid,
        public readonly ?string $type,
        public readonly ?string $apiVersion,
        public readonly ?string $uri,
        public readonly ?string $duration = '',
        public readonly ?string $transcriptionText = null,
        public readonly ?string $price = '',
        public readonly ?string $priceUnit = '',
        public readonly ?string $dateCreated = '',
        public readonly ?string $dateUpdated = '',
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
            status: (string) ($data['status'] ?? ''),
            recordingSid: isset($data['recording_sid']) ? (string) $data['recording_sid'] : null,
            type: isset($data['type']) ? (string) $data['type'] : null,
            apiVersion: isset($data['api_version']) ? (string) $data['api_version'] : null,
            uri: isset($data['uri']) ? (string) $data['uri'] : null,
            duration: isset($data['duration']) ? (string) $data['duration'] : null,
            transcriptionText: isset($data['transcription_text']) ? (string) $data['transcription_text'] : null,
            price: isset($data['price']) ? (string) $data['price'] : null,
            priceUnit: isset($data['price_unit']) ? (string) $data['price_unit'] : null,
            dateCreated: isset($data['date_created']) ? (string) $data['date_created'] : null,
            dateUpdated: isset($data['date_updated']) ? (string) $data['date_updated'] : null,
        );
    }
}
