<?php

declare(strict_types=1);

namespace VoiceML\Model;

/** Status callback block inside a Voice v2 Recording Configuration. */
final class VoiceV2RecordingStatusCallback implements Model
{
    /** @param list<string>|null $events */
    public function __construct(
        public readonly ?array $events = null,
        public readonly ?string $method = null,
        public readonly ?string $url = null,
    ) {
    }

    /** @param array<string,mixed> $data */
    public static function fromArray(array $data): self
    {
        $events = null;
        if (isset($data['events']) && is_array($data['events'])) {
            $events = [];
            foreach ($data['events'] as $event) {
                $events[] = (string) $event;
            }
        }
        return new self(
            events: $events,
            method: isset($data['method']) ? (string) $data['method'] : null,
            url: isset($data['url']) ? (string) $data['url'] : null,
        );
    }

    /** @return array<string,mixed> */
    public function toArray(): array
    {
        $out = [];
        if ($this->events !== null) {
            $out['events'] = $this->events;
        }
        if ($this->method !== null) {
            $out['method'] = $this->method;
        }
        if ($this->url !== null) {
            $out['url'] = $this->url;
        }
        return $out;
    }
}
