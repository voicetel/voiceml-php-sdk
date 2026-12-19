<?php

declare(strict_types=1);

namespace VoiceML\Model;

/** Result of an atomic DialingPermissions bulk-country update. */
final class VoiceV1DialingPermissionsCountryBulkUpdate implements Model
{
    public function __construct(
        public readonly int $updateCount = 0,
        public readonly ?string $updateRequest = null,
    ) {
    }

    /** @param array<string,mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            updateCount: (int) ($data['update_count'] ?? 0),
            updateRequest: isset($data['update_request']) ? (string) $data['update_request'] : null,
        );
    }
}
