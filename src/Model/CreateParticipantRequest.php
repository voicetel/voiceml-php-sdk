<?php

declare(strict_types=1);

namespace VoiceML\Model;

/**
 * Form body for `POST /Conferences/{sid}/Participants`. `from` and `to` are required.
 */
final class CreateParticipantRequest
{
    /**
     * @param list<string>|null $conferenceRecordingStatusCallbackEvent `in-progress`, `completed`,
     *        `failed`, `absent`; sent as repeated form keys.
     */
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
        public readonly ?string $waitUrl = null,
        public readonly ?string $waitMethod = null,
        public readonly ?string $beep = null,
        public readonly ?int $maxParticipants = null,
        public readonly ?bool $record = null,
        public readonly ?string $trim = null,
        public readonly ?string $recordingChannels = null,
        public readonly ?string $recordingTrack = null,
        public readonly ?string $recordingStatusCallback = null,
        public readonly ?string $recordingStatusCallbackMethod = null,
        public readonly ?string $conferenceRecord = null,
        public readonly ?string $conferenceTrim = null,
        public readonly ?string $conferenceRecordingStatusCallback = null,
        public readonly ?string $conferenceRecordingStatusCallbackMethod = null,
        public readonly ?array $conferenceRecordingStatusCallbackEvent = null,
        public readonly ?string $machineDetection = null,
        public readonly ?int $machineDetectionTimeout = null,
        public readonly ?int $machineDetectionSpeechThreshold = null,
        public readonly ?int $machineDetectionSpeechEndThreshold = null,
        public readonly ?int $machineDetectionSilenceTimeout = null,
        public readonly ?string $amdStatusCallback = null,
        public readonly ?string $amdStatusCallbackMethod = null,
        public readonly ?string $byoc = null,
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
            'WaitUrl' => $this->waitUrl,
            'WaitMethod' => $this->waitMethod,
            'Beep' => $this->beep,
            'MaxParticipants' => $this->maxParticipants,
            'Record' => $this->record,
            'Trim' => $this->trim,
            'RecordingChannels' => $this->recordingChannels,
            'RecordingTrack' => $this->recordingTrack,
            'RecordingStatusCallback' => $this->recordingStatusCallback,
            'RecordingStatusCallbackMethod' => $this->recordingStatusCallbackMethod,
            'ConferenceRecord' => $this->conferenceRecord,
            'ConferenceTrim' => $this->conferenceTrim,
            'ConferenceRecordingStatusCallback' => $this->conferenceRecordingStatusCallback,
            'ConferenceRecordingStatusCallbackMethod' => $this->conferenceRecordingStatusCallbackMethod,
            'ConferenceRecordingStatusCallbackEvent' => $this->conferenceRecordingStatusCallbackEvent,
            'MachineDetection' => $this->machineDetection,
            'MachineDetectionTimeout' => $this->machineDetectionTimeout,
            'MachineDetectionSpeechThreshold' => $this->machineDetectionSpeechThreshold,
            'MachineDetectionSpeechEndThreshold' => $this->machineDetectionSpeechEndThreshold,
            'MachineDetectionSilenceTimeout' => $this->machineDetectionSilenceTimeout,
            'AmdStatusCallback' => $this->amdStatusCallback,
            'AmdStatusCallbackMethod' => $this->amdStatusCallbackMethod,
            'Byoc' => $this->byoc,
        ];
    }
}
