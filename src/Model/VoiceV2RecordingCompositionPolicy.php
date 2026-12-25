<?php

declare(strict_types=1);

namespace VoiceML\Model;

/** Composition policy (channels, track, trim) of a Recording Configuration. */
final class VoiceV2RecordingCompositionPolicy implements Model
{
    public function __construct(
        public readonly ?string $channels = null,
        public readonly ?string $track = null,
        public readonly ?string $trim = null,
    ) {
    }

    /** @param array<string,mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            channels: isset($data['channels']) ? (string) $data['channels'] : null,
            track: isset($data['track']) ? (string) $data['track'] : null,
            trim: isset($data['trim']) ? (string) $data['trim'] : null,
        );
    }

    /** @return array<string,mixed> */
    public function toArray(): array
    {
        $out = [];
        if ($this->channels !== null) {
            $out['channels'] = $this->channels;
        }
        if ($this->track !== null) {
            $out['track'] = $this->track;
        }
        if ($this->trim !== null) {
            $out['trim'] = $this->trim;
        }
        return $out;
    }
}
