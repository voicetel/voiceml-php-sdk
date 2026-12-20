<?php

declare(strict_types=1);

namespace VoiceML\Model;

/**
 * A Notification resource (`/Notifications`, `/Calls/{sid}/Notifications`).
 */
final class Notification implements Model
{
    public function __construct(
        public readonly ?string $sid,
        public readonly ?string $accountSid,
        public readonly ?string $callSid,
        public readonly ?string $errorCode,
        public readonly ?string $log,
        public readonly ?string $messageDate,
        public readonly ?string $moreInfo,
        public readonly ?string $uri,
        public readonly ?string $dateCreated,
        public readonly ?string $dateUpdated,
        public readonly ?string $apiVersion = null,
        public readonly ?string $messageText = null,
        public readonly ?string $requestMethod = null,
        public readonly ?string $requestUrl = null,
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
            callSid: isset($data['call_sid']) ? (string) $data['call_sid'] : null,
            errorCode: isset($data['error_code']) ? (string) $data['error_code'] : null,
            log: isset($data['log']) ? (string) $data['log'] : null,
            messageDate: isset($data['message_date']) ? (string) $data['message_date'] : null,
            moreInfo: isset($data['more_info']) ? (string) $data['more_info'] : null,
            uri: isset($data['uri']) ? (string) $data['uri'] : null,
            dateCreated: isset($data['date_created']) ? (string) $data['date_created'] : null,
            dateUpdated: isset($data['date_updated']) ? (string) $data['date_updated'] : null,
            apiVersion: isset($data['api_version']) ? (string) $data['api_version'] : null,
            messageText: isset($data['message_text']) ? (string) $data['message_text'] : null,
            requestMethod: isset($data['request_method']) ? (string) $data['request_method'] : null,
            requestUrl: isset($data['request_url']) ? (string) $data['request_url'] : null,
        );
    }
}
