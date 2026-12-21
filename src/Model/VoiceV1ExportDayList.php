<?php

declare(strict_types=1);

namespace VoiceML\Model;

/** Paginated `/v1/Exports/Calls/Days` response. */
final class VoiceV1ExportDayList implements Model
{
    /** @param list<VoiceV1ExportDay> $days */
    public function __construct(
        public readonly array $days,
        public readonly VoiceV1Meta $meta,
    ) {
    }

    /** @param array<string,mixed> $data */
    public static function fromArray(array $data): self
    {
        $items = [];
        foreach ((array) ($data['days'] ?? []) as $row) {
            if (is_array($row)) {
                $items[] = VoiceV1ExportDay::fromArray($row);
            }
        }

        return new self(
            days: $items,
            meta: VoiceV1Meta::fromArray(is_array($data['meta'] ?? null) ? $data['meta'] : []),
        );
    }
}
