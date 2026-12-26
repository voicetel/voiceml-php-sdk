<?php

declare(strict_types=1);

namespace VoiceML\Model;

/** Body for `POST /SIP/Domains/{DomainSid}/MessageWaiting/{Username}.json`. */
final class UpdateSipMessageWaitingRequest extends FormRequest
{
    public function __construct(
        public readonly ?int $newMessages = null,
        public readonly ?int $oldMessages = null,
    ) {
    }

    protected static function fieldMap(): array
    {
        return [
            'NewMessages' => 'newMessages',
            'OldMessages' => 'oldMessages',
        ];
    }
}
