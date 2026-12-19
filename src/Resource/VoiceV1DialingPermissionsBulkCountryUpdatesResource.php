<?php

declare(strict_types=1);

namespace VoiceML\Resource;

use VoiceML\Model\CreateVoiceV1DialingPermissionsBulkCountryUpdateRequest;
use VoiceML\Model\VoiceV1DialingPermissionsCountryBulkUpdate;

/** Atomic bulk updates to Voice DialingPermissions countries. */
final class VoiceV1DialingPermissionsBulkCountryUpdatesResource extends Resource
{
    /** @param array<string,mixed>|CreateVoiceV1DialingPermissionsBulkCountryUpdateRequest $body */
    public function create(array|CreateVoiceV1DialingPermissionsBulkCountryUpdateRequest $body): VoiceV1DialingPermissionsCountryBulkUpdate
    {
        $form = $body instanceof CreateVoiceV1DialingPermissionsBulkCountryUpdateRequest
            ? $body->toForm() : $body;
        /** @var array<string,mixed> $raw */
        $raw = $this->transport->request(
            'POST',
            $this->v1Path('DialingPermissions', 'BulkCountryUpdates'),
            null,
            $form,
        );
        return VoiceV1DialingPermissionsCountryBulkUpdate::fromArray($raw);
    }
}
