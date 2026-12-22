<?php

declare(strict_types=1);

namespace VoiceML\Model;

/**
 * Body for `POST .../Credentials/{Sid}/ProvisionCodes.json`.
 *
 * `domain` is a bare provisioning label under `vml.voice.tel`, or the full
 * `<label>.vml.voice.tel` name.
 */
final class CreateSipProvisionCodeRequest extends FormRequest
{
    public function __construct(
        public readonly string $domain,
    ) {
    }

    protected static function fieldMap(): array
    {
        return [
            'Domain' => 'domain',
        ];
    }
}
