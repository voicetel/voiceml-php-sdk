<?php

declare(strict_types=1);

namespace VoiceML\Model;

/** A country and the account's Voice DialingPermissions for it. */
final class VoiceV1DialingPermissionsCountry implements Model
{
    /**
     * @param list<string>|null $countryCodes
     * @param array<string,string>|null $links
     */
    public function __construct(
        public readonly ?string $isoCode = null,
        public readonly ?string $name = null,
        public readonly ?string $continent = null,
        public readonly ?array $countryCodes = null,
        public readonly ?bool $lowRiskNumbersEnabled = null,
        public readonly ?bool $highRiskSpecialNumbersEnabled = null,
        public readonly ?bool $highRiskTollfraudNumbersEnabled = null,
        public readonly ?string $url = null,
        public readonly ?array $links = null,
    ) {
    }

    /** @param array<string,mixed> $data */
    public static function fromArray(array $data): self
    {
        $countryCodes = isset($data['country_codes']) && is_array($data['country_codes'])
            ? array_values(array_map(static fn ($v): string => (string) $v, $data['country_codes']))
            : null;
        $links = isset($data['links']) && is_array($data['links'])
            ? array_map(static fn ($v): string => (string) $v, $data['links'])
            : null;

        return new self(
            isoCode: isset($data['iso_code']) ? (string) $data['iso_code'] : null,
            name: isset($data['name']) ? (string) $data['name'] : null,
            continent: isset($data['continent']) ? (string) $data['continent'] : null,
            countryCodes: $countryCodes,
            lowRiskNumbersEnabled: isset($data['low_risk_numbers_enabled'])
                ? (bool) $data['low_risk_numbers_enabled'] : null,
            highRiskSpecialNumbersEnabled: isset($data['high_risk_special_numbers_enabled'])
                ? (bool) $data['high_risk_special_numbers_enabled'] : null,
            highRiskTollfraudNumbersEnabled: isset($data['high_risk_tollfraud_numbers_enabled'])
                ? (bool) $data['high_risk_tollfraud_numbers_enabled'] : null,
            url: isset($data['url']) ? (string) $data['url'] : null,
            links: $links,
        );
    }
}
