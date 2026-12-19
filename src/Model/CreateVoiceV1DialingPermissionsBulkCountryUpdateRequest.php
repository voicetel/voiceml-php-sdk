<?php

declare(strict_types=1);

namespace VoiceML\Model;

/** Body for `POST /v1/DialingPermissions/BulkCountryUpdates`. */
final class CreateVoiceV1DialingPermissionsBulkCountryUpdateRequest extends FormRequest
{
    /** @param string $updateRequest JSON array of complete country-permission objects. */
    public function __construct(public readonly string $updateRequest)
    {
    }

    protected static function fieldMap(): array
    {
        return ['UpdateRequest' => 'updateRequest'];
    }
}
