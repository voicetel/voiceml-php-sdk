<?php

declare(strict_types=1);

namespace VoiceML\Model;

/** Body for `POST /SIP/Domains`. */
final class CreateSipDomainRequest extends FormRequest
{
    public function __construct(
        public readonly string $domainName,
        public readonly ?string $friendlyName = null,
        public readonly ?string $voiceUrl = null,
        public readonly ?string $voiceMethod = null,
        public readonly ?string $voiceFallbackUrl = null,
        public readonly ?string $voiceFallbackMethod = null,
        public readonly ?string $voiceStatusCallbackUrl = null,
        public readonly ?string $voiceStatusCallbackMethod = null,
        public readonly ?bool $sipRegistration = null,
        public readonly ?bool $secure = null,
        public readonly ?bool $emergencyCallingEnabled = null,
        public readonly ?string $byocTrunkSid = null,
        public readonly ?string $emergencyCallerSid = null,
        public readonly ?string $transferCallerId = null,
        public readonly ?string $transferMode = null,
    ) {
    }

    protected static function fieldMap(): array
    {
        return [
            'DomainName' => 'domainName',
            'FriendlyName' => 'friendlyName',
            'VoiceUrl' => 'voiceUrl',
            'VoiceMethod' => 'voiceMethod',
            'VoiceFallbackUrl' => 'voiceFallbackUrl',
            'VoiceFallbackMethod' => 'voiceFallbackMethod',
            'VoiceStatusCallbackUrl' => 'voiceStatusCallbackUrl',
            'VoiceStatusCallbackMethod' => 'voiceStatusCallbackMethod',
            'SipRegistration' => 'sipRegistration',
            'Secure' => 'secure',
            'EmergencyCallingEnabled' => 'emergencyCallingEnabled',
            'ByocTrunkSid' => 'byocTrunkSid',
            'EmergencyCallerSid' => 'emergencyCallerSid',
            'TransferCallerId' => 'transferCallerId',
            'TransferMode' => 'transferMode',
        ];
    }
}
