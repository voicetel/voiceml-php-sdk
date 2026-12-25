<?php

declare(strict_types=1);

namespace VoiceML\Model;

/** JSON body for creating or full-replacing a Voice v2 Recording Configuration. */
final class VoiceV2RecordingConfigurationRequest
{
    /** @param array<string,mixed>|VoiceV2RecordingConfigurationObject $configuration */
    public function __construct(
        public readonly array|VoiceV2RecordingConfigurationObject $configuration,
        public readonly ?string $description = null,
        public readonly ?string $uniqueName = null,
    ) {
    }


    /** @param array<string,mixed> $data */
    public static function fromArray(array $data): self
    {
        $configuration = $data['configuration'] ?? [];
        return new self(
            configuration: is_array($configuration) ? $configuration : [],
            description: isset($data['description']) ? (string) $data['description'] : null,
            uniqueName: isset($data['unique_name']) ? (string) $data['unique_name'] : null,
        );
    }

    /** @return array<string,mixed> */
    public function toArray(): array
    {
        $configuration = $this->configuration instanceof VoiceV2RecordingConfigurationObject
            ? $this->configuration->toArray()
            : $this->configuration;
        $out = ['configuration' => $configuration !== [] ? $configuration : new \stdClass()];
        if ($this->description !== null) {
            $out['description'] = $this->description;
        }
        if ($this->uniqueName !== null) {
            $out['unique_name'] = $this->uniqueName;
        }
        return $out;
    }
}
