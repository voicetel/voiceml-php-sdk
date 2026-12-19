<?php

declare(strict_types=1);

namespace VoiceML\Resource;

use VoiceML\Transport;

/** Voice v1 DialingPermissions resources. */
final class VoiceV1DialingPermissionsResource
{
    public readonly VoiceV1DialingPermissionsBulkCountryUpdatesResource $bulkCountryUpdates;
    public readonly VoiceV1DialingPermissionsCountriesResource $countries;
    public readonly VoiceV1SettingsResource $settings;

    public function __construct(Transport $transport)
    {
        $this->bulkCountryUpdates = new VoiceV1DialingPermissionsBulkCountryUpdatesResource($transport);
        $this->countries = new VoiceV1DialingPermissionsCountriesResource($transport);
        $this->settings = new VoiceV1SettingsResource($transport);
    }
}
