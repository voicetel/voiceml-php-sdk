<?php

declare(strict_types=1);

namespace VoiceML\Model;

/**
 * Form body for `POST /Conferences/{sid}/Participants`. `from` and `to` are required.
 */
final class CreateParticipantRequest
{
    public function __construct(
        public readonly string $from,
        public readonly string $to,
        public readonly ?string $label = null,
        public readonly ?bool $muted = null,
        public readonly ?bool $startConferenceOnEnter = null,
        public readonly ?bool $endConferenceOnExit = null,
        public readonly ?int $timeout = null,
        public readonly ?string $statusCallback = null,
        public readonly ?string $statusCallbackMethod = null,
        public readonly ?string $statusCallbackEvent = null,
        public readonly ?string $conferenceStatusCallback = null,
        public readonly ?string $conferenceStatusCallbackMethod = null,
        public readonly ?string $conferenceStatusCallbackEvent = null,
        public readonly ?string $callSidToCoach = null,
        public readonly ?string $clientNotificationUrl = null,
        public readonly ?bool $coaching = null,
        public readonly ?int $timeLimit = null,
    ) {
    }

    /**
     * @return array<string,mixed>
     */
    public function toForm(): array
    {
        return [
            'From' => $this->from,
            'To' => $this->to,
            'Label' => $this->label,
            'Muted' => $this->muted,
            'StartConferenceOnEnter' => $this->startConferenceOnEnter,
            'EndConferenceOnExit' => $this->endConferenceOnExit,
            'Timeout' => $this->timeout,
            'StatusCallback' => $this->statusCallback,
            'StatusCallbackMethod' => $this->statusCallbackMethod,
            'StatusCallbackEvent' => $this->statusCallbackEvent,
            'ConferenceStatusCallback' => $this->conferenceStatusCallback,
            'ConferenceStatusCallbackMethod' => $this->conferenceStatusCallbackMethod,
            'ConferenceStatusCallbackEvent' => $this->conferenceStatusCallbackEvent,
            'CallSidToCoach' => $this->callSidToCoach,
            'ClientNotificationUrl' => $this->clientNotificationUrl,
            'Coaching' => $this->coaching,
            'TimeLimit' => $this->timeLimit,
        ];
    }
}
