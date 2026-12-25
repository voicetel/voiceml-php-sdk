<?php

declare(strict_types=1);

namespace VoiceML\Model;

/** A Voice v2 Recording Configuration resource. */
final class VoiceV2RecordingConfiguration implements Model
{
    public function __construct(
        public readonly ?string $id = null,
        public readonly ?string $accountSid = null,
        public readonly ?VoiceV2RecordingConfigurationObject $configuration = null,
        public readonly ?string $dateCreated = null,
        public readonly ?string $dateUpdated = null,
        public readonly ?string $description = null,
        public readonly ?string $uniqueName = null,
    ) {
    }

    /** @param array<string,mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            id: isset($data['id']) ? (string) $data['id'] : null,
            accountSid: isset($data['account_sid']) ? (string) $data['account_sid'] : null,
            configuration: isset($data['configuration']) && is_array($data['configuration'])
                ? VoiceV2RecordingConfigurationObject::fromArray($data['configuration']) : null,
            dateCreated: isset($data['date_created']) ? (string) $data['date_created'] : null,
            dateUpdated: isset($data['date_updated']) ? (string) $data['date_updated'] : null,
            description: isset($data['description']) ? (string) $data['description'] : null,
            uniqueName: isset($data['unique_name']) ? (string) $data['unique_name'] : null,
        );
    }
}
