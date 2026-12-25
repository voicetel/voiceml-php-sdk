<?php

declare(strict_types=1);

namespace VoiceML\Model;

/** Configuration object inside a Voice v2 Recording Configuration (wire keys camelCase). */
final class VoiceV2RecordingConfigurationObject implements Model
{
    /**
     * @param list<VoiceV2RecordingFeature|array<string,mixed>>|null $features
     * @param list<VoiceV2RecordingMediaTransformation|array<string,mixed>>|null $mediaTransformations
     */
    public function __construct(
        public readonly ?string $configurationType = null,
        public readonly ?VoiceV2RecordingCompositionPolicy $compositionPolicy = null,
        public readonly ?VoiceV2RecordingStatusCallback $callRecordingStatusCallback = null,
        public readonly ?VoiceV2RecordingStatusCallback $conferenceRecordingStatusCallback = null,
        public readonly ?array $features = null,
        public readonly ?array $mediaTransformations = null,
    ) {
    }

    /** @param array<string,mixed> $data */
    public static function fromArray(array $data): self
    {
        $features = null;
        if (isset($data['features']) && is_array($data['features'])) {
            $features = [];
            foreach ($data['features'] as $feature) {
                if (is_array($feature)) {
                    $features[] = VoiceV2RecordingFeature::fromArray($feature);
                }
            }
        }
        $transformations = null;
        if (isset($data['mediaTransformations']) && is_array($data['mediaTransformations'])) {
            $transformations = [];
            foreach ($data['mediaTransformations'] as $item) {
                if (is_array($item)) {
                    $transformations[] = VoiceV2RecordingMediaTransformation::fromArray($item);
                }
            }
        }

        return new self(
            configurationType: isset($data['configurationType']) ? (string) $data['configurationType'] : null,
            compositionPolicy: isset($data['compositionPolicy']) && is_array($data['compositionPolicy'])
                ? VoiceV2RecordingCompositionPolicy::fromArray($data['compositionPolicy']) : null,
            callRecordingStatusCallback: isset($data['callRecordingStatusCallback']) && is_array($data['callRecordingStatusCallback'])
                ? VoiceV2RecordingStatusCallback::fromArray($data['callRecordingStatusCallback']) : null,
            conferenceRecordingStatusCallback: isset($data['conferenceRecordingStatusCallback']) && is_array($data['conferenceRecordingStatusCallback'])
                ? VoiceV2RecordingStatusCallback::fromArray($data['conferenceRecordingStatusCallback']) : null,
            features: $features,
            mediaTransformations: $transformations,
        );
    }

    /** @return array<string,mixed> */
    public function toArray(): array
    {
        $out = [];
        if ($this->callRecordingStatusCallback !== null) {
            $out['callRecordingStatusCallback'] = $this->callRecordingStatusCallback->toArray();
        }
        if ($this->compositionPolicy !== null) {
            $out['compositionPolicy'] = $this->compositionPolicy->toArray();
        }
        if ($this->conferenceRecordingStatusCallback !== null) {
            $out['conferenceRecordingStatusCallback'] = $this->conferenceRecordingStatusCallback->toArray();
        }
        if ($this->configurationType !== null) {
            $out['configurationType'] = $this->configurationType;
        }
        if ($this->features !== null) {
            $out['features'] = array_map(
                static fn (mixed $f): mixed => $f instanceof VoiceV2RecordingFeature ? $f->toArray() : $f,
                $this->features,
            );
        }
        if ($this->mediaTransformations !== null) {
            $out['mediaTransformations'] = array_map(
                static fn (mixed $m): mixed => $m instanceof VoiceV2RecordingMediaTransformation ? $m->toArray() : $m,
                $this->mediaTransformations,
            );
        }
        return $out;
    }
}
