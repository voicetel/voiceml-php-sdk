<?php

declare(strict_types=1);

namespace VoiceML\Model;

/** A Calls Day file in the Voice v1 Bulk Export catalog. */
final class VoiceV1ExportDay implements Model
{
    public function __construct(
        public readonly ?string $createDate = null,
        public readonly string $day = '',
        public readonly ?string $friendlyName = null,
        public readonly ?string $redirectTo = null,
        public readonly string $resourceType = '',
        public readonly int $size = 0,
    ) {
    }

    /** @param array<string,mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            createDate: isset($data['create_date']) ? (string) $data['create_date'] : null,
            day: (string) ($data['day'] ?? ''),
            friendlyName: isset($data['friendly_name']) ? (string) $data['friendly_name'] : null,
            redirectTo: isset($data['redirect_to']) ? (string) $data['redirect_to'] : null,
            resourceType: (string) ($data['resource_type'] ?? ''),
            size: (int) ($data['size'] ?? 0),
        );
    }
}
