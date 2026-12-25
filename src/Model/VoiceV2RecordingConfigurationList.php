<?php

declare(strict_types=1);

namespace VoiceML\Model;

/** One {content, meta} page of Voice v2 Recording Configurations. */
final class VoiceV2RecordingConfigurationList implements Model
{
    /** @param list<VoiceV2RecordingConfiguration> $content */
    public function __construct(
        public readonly array $content = [],
        public readonly ?VoiceV2RecordingConfigurationListMeta $meta = null,
    ) {
    }

    /** @param array<string,mixed> $data */
    public static function fromArray(array $data): self
    {
        $content = [];
        if (isset($data['content']) && is_array($data['content'])) {
            foreach ($data['content'] as $item) {
                if (is_array($item)) {
                    $content[] = VoiceV2RecordingConfiguration::fromArray($item);
                }
            }
        }
        return new self(
            content: $content,
            meta: isset($data['meta']) && is_array($data['meta'])
                ? VoiceV2RecordingConfigurationListMeta::fromArray($data['meta']) : null,
        );
    }
}
