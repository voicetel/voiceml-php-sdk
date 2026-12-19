<?php

declare(strict_types=1);

namespace VoiceML\Model;

/** Body for `POST /SIP/Domains/{DomainSid}/Recording`. */
final class UpdateSipDomainRecordingRequest extends FormRequest
{
    public function __construct(
        public readonly ?string $mode = null,
        public readonly ?string $trim = null,
    ) {
    }

    protected static function fieldMap(): array
    {
        return [
            'Mode' => 'mode',
            'Trim' => 'trim',
        ];
    }
}
