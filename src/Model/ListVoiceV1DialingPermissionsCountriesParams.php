<?php

declare(strict_types=1);

namespace VoiceML\Model;

/** Filters and cursor parameters for DialingPermissions Countries. */
final class ListVoiceV1DialingPermissionsCountriesParams
{
    public function __construct(
        public readonly ?string $isoCode = null,
        public readonly ?string $continent = null,
        public readonly ?string $countryCode = null,
        public readonly ?string $lowRiskNumbersEnabled = null,
        public readonly ?string $highRiskSpecialNumbersEnabled = null,
        public readonly ?string $highRiskTollfraudNumbersEnabled = null,
        public readonly ?int $pageSize = null,
        public readonly ?int $page = null,
        public readonly ?string $pageToken = null,
    ) {
    }

    /** @return array<string,mixed> */
    public function toQuery(): array
    {
        return [
            'IsoCode' => $this->isoCode,
            'Continent' => $this->continent,
            'CountryCode' => $this->countryCode,
            'LowRiskNumbersEnabled' => $this->lowRiskNumbersEnabled,
            'HighRiskSpecialNumbersEnabled' => $this->highRiskSpecialNumbersEnabled,
            'HighRiskTollfraudNumbersEnabled' => $this->highRiskTollfraudNumbersEnabled,
            'PageSize' => $this->pageSize,
            'Page' => $this->page,
            'PageToken' => $this->pageToken,
        ];
    }
}
