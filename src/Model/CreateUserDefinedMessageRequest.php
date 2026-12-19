<?php

declare(strict_types=1);

namespace VoiceML\Model;

/** Body for `POST /Calls/{CallSid}/UserDefinedMessages`. */
final class CreateUserDefinedMessageRequest extends FormRequest
{
    public function __construct(
        public readonly string $content,
        public readonly ?string $idempotencyKey = null,
    ) {
    }

    protected static function fieldMap(): array
    {
        return [
            'Content' => 'content',
            'IdempotencyKey' => 'idempotencyKey',
        ];
    }
}
