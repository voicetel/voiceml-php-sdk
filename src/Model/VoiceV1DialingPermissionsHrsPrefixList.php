<?php

declare(strict_types=1);

namespace VoiceML\Model;

/** A page of high-risk special-call prefixes. */
final class VoiceV1DialingPermissionsHrsPrefixList implements Model
{
    /** @param list<VoiceV1DialingPermissionsHrsPrefix> $content */
    public function __construct(
        public readonly array $content,
        public readonly VoiceV1Meta $meta,
    ) {
    }

    /** @param array<string,mixed> $data */
    public static function fromArray(array $data): self
    {
        $items = [];
        foreach ((array) ($data['content'] ?? []) as $row) {
            if (is_array($row)) {
                $items[] = VoiceV1DialingPermissionsHrsPrefix::fromArray($row);
            }
        }

        return new self(
            content: $items,
            meta: VoiceV1Meta::fromArray(is_array($data['meta'] ?? null) ? $data['meta'] : []),
        );
    }
}
