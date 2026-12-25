<?php

declare(strict_types=1);

namespace VoiceML\Model;

/** One mediaTransformations entry of a Voice v2 Recording Configuration. */
final class VoiceV2RecordingMediaTransformation implements Model
{
    public function __construct(
        public readonly ?string $description = null,
        public readonly ?string $mediaTransformationId = null,
        public readonly ?string $type = null,
    ) {
    }

    /** @param array<string,mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            description: isset($data['description']) ? (string) $data['description'] : null,
            mediaTransformationId: isset($data['mediaTransformationId']) ? (string) $data['mediaTransformationId'] : null,
            type: isset($data['type']) ? (string) $data['type'] : null,
        );
    }

    /** @return array<string,mixed> */
    public function toArray(): array
    {
        $out = [];
        if ($this->description !== null) {
            $out['description'] = $this->description;
        }
        if ($this->mediaTransformationId !== null) {
            $out['mediaTransformationId'] = $this->mediaTransformationId;
        }
        if ($this->type !== null) {
            $out['type'] = $this->type;
        }
        return $out;
    }
}
