<?php

declare(strict_types=1);

namespace VoiceML\Model;

/**
 * Body for `POST /Conferences/{sid}/Participants/{CallSid}`.
 *
 * Every field is optional; only the fields that are set are sent.
 * `announceUrl` is refused before the conference starts and while the
 * participant is on hold.
 */
final class UpdateParticipantRequest extends FormRequest
{
    public function __construct(
        public readonly ?bool $muted = null,
        public readonly ?bool $hold = null,
        public readonly ?string $callSidToCoach = null,
        public readonly ?bool $coaching = null,
        public readonly ?string $announceUrl = null,
        public readonly ?string $announceMethod = null,
        public readonly ?string $holdUrl = null,
        public readonly ?string $holdMethod = null,
        public readonly ?bool $beepOnExit = null,
        public readonly ?bool $endConferenceOnExit = null,
    ) {
    }

    protected static function fieldMap(): array
    {
        return [
            'Muted' => 'muted',
            'Hold' => 'hold',
            'CallSidToCoach' => 'callSidToCoach',
            'Coaching' => 'coaching',
            'AnnounceUrl' => 'announceUrl',
            'AnnounceMethod' => 'announceMethod',
            'HoldUrl' => 'holdUrl',
            'HoldMethod' => 'holdMethod',
            'BeepOnExit' => 'beepOnExit',
            'EndConferenceOnExit' => 'endConferenceOnExit',
        ];
    }
}
