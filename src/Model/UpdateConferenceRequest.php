<?php

declare(strict_types=1);

namespace VoiceML\Model;

/**
 * Body for `POST /Conferences/{sid}`. Every field is optional: send
 * `status: 'completed'` to end the conference, or `announceUrl` to play audio
 * (or run TwiML with Play, Say, Pause or Redirect) to the whole conference.
 * {@see EndConferenceRequest} is the shorthand for ending it.
 */
final class UpdateConferenceRequest extends FormRequest
{
    public function __construct(
        public readonly ?string $status = null,
        public readonly ?string $announceUrl = null,
        public readonly ?string $announceMethod = null,
    ) {
    }

    protected static function fieldMap(): array
    {
        return [
            'Status' => 'status',
            'AnnounceUrl' => 'announceUrl',
            'AnnounceMethod' => 'announceMethod',
        ];
    }
}
