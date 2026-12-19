<?php

declare(strict_types=1);

namespace VoiceML\Model;

/** Body for `POST /Calls/{CallSid}/UserDefinedMessageSubscriptions`. */
final class CreateUserDefinedMessageSubscriptionRequest extends FormRequest
{
    public function __construct(
        public readonly string $callback,
        public readonly ?string $method = null,
        public readonly ?string $idempotencyKey = null,
    ) {
    }

    protected static function fieldMap(): array
    {
        return [
            'Callback' => 'callback',
            'Method' => 'method',
            'IdempotencyKey' => 'idempotencyKey',
        ];
    }
}
