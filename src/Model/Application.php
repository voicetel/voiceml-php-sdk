<?php

declare(strict_types=1);

namespace VoiceML\Model;

final class Application implements Model
{
    public function __construct(
        public readonly ?string $sid,
        public readonly ?string $accountSid,
        public readonly ?string $friendlyName,
        public readonly ?string $apiVersion,
        public readonly ?string $voiceUrl,
        public readonly ?bool $voiceCallerIdLookup,
        public readonly ?string $dateCreated,
        public readonly ?string $dateUpdated,
        public readonly ?string $uri,
        public readonly ?string $voiceMethod = null,
        public readonly ?string $voiceFallbackUrl = null,
        public readonly ?string $voiceFallbackMethod = null,
        public readonly ?string $statusCallback = null,
        public readonly ?string $statusCallbackMethod = null,
        public readonly ?string $statusCallbackEvent = null,
        public readonly ?string $smsUrl = null,
        public readonly ?string $smsMethod = null,
        public readonly ?string $smsFallbackUrl = null,
        public readonly ?string $smsFallbackMethod = null,
        public readonly ?string $messageStatusCallback = null,
        public readonly ?string $smsStatusCallback = null,
        public readonly ?bool $publicApplicationConnectEnabled = null,
    ) {
    }

    /**
     * @param array<string,mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            sid: isset($data['sid']) ? (string) $data['sid'] : null,
            accountSid: isset($data['account_sid']) ? (string) $data['account_sid'] : null,
            friendlyName: isset($data['friendly_name']) ? (string) $data['friendly_name'] : null,
            apiVersion: isset($data['api_version']) ? (string) $data['api_version'] : null,
            voiceUrl: isset($data['voice_url']) ? (string) $data['voice_url'] : null,
            voiceCallerIdLookup: isset($data['voice_caller_id_lookup']) ? (bool) $data['voice_caller_id_lookup'] : null,
            dateCreated: isset($data['date_created']) ? (string) $data['date_created'] : null,
            dateUpdated: isset($data['date_updated']) ? (string) $data['date_updated'] : null,
            uri: isset($data['uri']) ? (string) $data['uri'] : null,
            voiceMethod: isset($data['voice_method']) ? (string) $data['voice_method'] : null,
            voiceFallbackUrl: isset($data['voice_fallback_url']) ? (string) $data['voice_fallback_url'] : null,
            voiceFallbackMethod: isset($data['voice_fallback_method']) ? (string) $data['voice_fallback_method'] : null,
            statusCallback: isset($data['status_callback']) ? (string) $data['status_callback'] : null,
            statusCallbackMethod: isset($data['status_callback_method']) ? (string) $data['status_callback_method'] : null,
            statusCallbackEvent: isset($data['status_callback_event']) ? (string) $data['status_callback_event'] : null,
            smsUrl: isset($data['sms_url']) ? (string) $data['sms_url'] : null,
            smsMethod: isset($data['sms_method']) ? (string) $data['sms_method'] : null,
            smsFallbackUrl: isset($data['sms_fallback_url']) ? (string) $data['sms_fallback_url'] : null,
            smsFallbackMethod: isset($data['sms_fallback_method']) ? (string) $data['sms_fallback_method'] : null,
            messageStatusCallback: isset($data['message_status_callback']) ? (string) $data['message_status_callback'] : null,
            smsStatusCallback: isset($data['sms_status_callback']) ? (string) $data['sms_status_callback'] : null,
            publicApplicationConnectEnabled: isset($data['public_application_connect_enabled'])
                ? (bool) $data['public_application_connect_enabled'] : null,
        );
    }
}
