<?php

declare(strict_types=1);

namespace VoiceML\Model;

final class Participant implements Model
{
    public function __construct(
        public readonly ?string $callSid,
        public readonly ?string $conferenceSid,
        public readonly ?string $accountSid,
        public readonly ?bool $muted,
        public readonly ?bool $hold,
        public readonly ?bool $coaching,
        public readonly ?bool $startConferenceOnEnter,
        public readonly ?bool $endConferenceOnExit,
        public readonly string $status,
        public readonly string $apiVersion,
        public readonly ?string $uri,
        public readonly ?string $callSidToCoach = null,
        public readonly ?string $queueTime = '0',
        public readonly ?string $label = null,
        public readonly ?string $dateCreated = null,
        public readonly ?string $dateUpdated = null,
    ) {
    }

    /**
     * @param array<string,mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            callSid: isset($data['call_sid']) ? (string) $data['call_sid'] : null,
            conferenceSid: isset($data['conference_sid']) ? (string) $data['conference_sid'] : null,
            accountSid: isset($data['account_sid']) ? (string) $data['account_sid'] : null,
            muted: isset($data['muted']) ? (bool) $data['muted'] : null,
            hold: isset($data['hold']) ? (bool) $data['hold'] : null,
            coaching: isset($data['coaching']) ? (bool) $data['coaching'] : null,
            callSidToCoach: isset($data['call_sid_to_coach']) && $data['call_sid_to_coach'] !== ''
                ? (string) $data['call_sid_to_coach']
                : null,
            queueTime: isset($data['queue_time']) ? (string) $data['queue_time'] : null,
            startConferenceOnEnter: isset($data['start_conference_on_enter']) ? (bool) $data['start_conference_on_enter'] : null,
            endConferenceOnExit: isset($data['end_conference_on_exit']) ? (bool) $data['end_conference_on_exit'] : null,
            status: (string) ($data['status'] ?? ''),
            apiVersion: (string) ($data['api_version'] ?? ''),
            uri: isset($data['uri']) ? (string) $data['uri'] : null,
            label: isset($data['label']) ? (string) $data['label'] : null,
            dateCreated: isset($data['date_created']) ? (string) $data['date_created'] : null,
            dateUpdated: isset($data['date_updated']) ? (string) $data['date_updated'] : null,
        );
    }
}
