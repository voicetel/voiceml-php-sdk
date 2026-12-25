<?php

declare(strict_types=1);

namespace VoiceML\Model;

/** Meta block of a Voice v2 Recording Configurations list page. */
final class VoiceV2RecordingConfigurationListMeta implements Model
{
    public function __construct(
        public readonly ?bool $directToken = null,
        public readonly ?string $listKey = null,
        public readonly ?string $nextToken = null,
        public readonly ?int $pageSize = null,
        public readonly ?string $previousToken = null,
    ) {
    }

    /** @param array<string,mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            directToken: isset($data['direct_token']) ? (bool) $data['direct_token'] : null,
            listKey: isset($data['list_key']) ? (string) $data['list_key'] : null,
            nextToken: isset($data['next_token']) ? (string) $data['next_token'] : null,
            pageSize: isset($data['page_size']) ? (int) $data['page_size'] : null,
            previousToken: isset($data['previous_token']) ? (string) $data['previous_token'] : null,
        );
    }
}
