<?php

declare(strict_types=1);

namespace VoiceML\Resource;

use VoiceML\Model\ListVoiceV1DialingPermissionsCountriesParams;
use VoiceML\Model\VoiceV1DialingPermissionsCountry;
use VoiceML\Model\VoiceV1DialingPermissionsCountryList;

/** Voice v1 DialingPermissions Countries and their high-risk prefixes. */
final class VoiceV1DialingPermissionsCountriesResource extends Resource
{
    /** @param array<string,mixed>|ListVoiceV1DialingPermissionsCountriesParams $params */
    public function list(array|ListVoiceV1DialingPermissionsCountriesParams $params = []): VoiceV1DialingPermissionsCountryList
    {
        $query = $params instanceof ListVoiceV1DialingPermissionsCountriesParams ? $params->toQuery() : $params;
        /** @var array<string,mixed> $raw */
        $raw = $this->transport->request('GET', $this->v1Path('DialingPermissions', 'Countries'), $query);
        return VoiceV1DialingPermissionsCountryList::fromArray($raw);
    }

    public function fetch(string $isoCode): VoiceV1DialingPermissionsCountry
    {
        /** @var array<string,mixed> $raw */
        $raw = $this->transport->request(
            'GET',
            $this->v1Path('DialingPermissions', 'Countries', $isoCode),
        );
        return VoiceV1DialingPermissionsCountry::fromArray($raw);
    }

    public function highRiskSpecialPrefixes(string $isoCode): VoiceV1DialingPermissionsHighRiskSpecialPrefixesResource
    {
        return new VoiceV1DialingPermissionsHighRiskSpecialPrefixesResource($this->transport, $isoCode);
    }
}
