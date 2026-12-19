<?php

declare(strict_types=1);

namespace VoiceML\Model;

/** A high-risk special-call prefix for a DialingPermissions country. */
final class VoiceV1DialingPermissionsHrsPrefix implements Model
{
    public function __construct(public readonly ?string $prefix = null)
    {
    }

    /** @param array<string,mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(prefix: isset($data['prefix']) ? (string) $data['prefix'] : null);
    }
}
