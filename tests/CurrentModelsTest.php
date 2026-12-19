<?php

declare(strict_types=1);

namespace VoiceML\Tests;

use PHPUnit\Framework\TestCase;
use VoiceML\Model\Call;
use VoiceML\Model\SipDomain;
use VoiceML\Model\SipDomainRecording;
use VoiceML\Model\VoiceV1DialingPermissionsCountry;
use VoiceML\Model\VoiceV1DialingPermissionsCountryBulkUpdate;
use VoiceML\Model\VoiceV1DialingPermissionsCountryList;
use VoiceML\Model\VoiceV1DialingPermissionsHrsPrefixList;

final class CurrentModelsTest extends TestCase
{
    public function testDialingPermissionsCountryDecodesEveryCurrentField(): void
    {
        $country = VoiceV1DialingPermissionsCountry::fromArray([
            'iso_code' => 'US',
            'name' => 'United States',
            'continent' => 'North America',
            'country_codes' => ['+1'],
            'low_risk_numbers_enabled' => true,
            'high_risk_special_numbers_enabled' => false,
            'high_risk_tollfraud_numbers_enabled' => true,
            'url' => 'https://voice.twilio.com/v1/DialingPermissions/Countries/US',
            'links' => [
                'high_risk_special_prefixes' => 'https://voice.twilio.com/v1/DialingPermissions/Countries/US/HighRiskSpecialPrefixes',
            ],
        ]);

        self::assertSame('US', $country->isoCode);
        self::assertSame('United States', $country->name);
        self::assertSame('North America', $country->continent);
        self::assertSame(['+1'], $country->countryCodes);
        self::assertTrue($country->lowRiskNumbersEnabled);
        self::assertFalse($country->highRiskSpecialNumbersEnabled);
        self::assertTrue($country->highRiskTollfraudNumbersEnabled);
        self::assertSame('https://voice.twilio.com/v1/DialingPermissions/Countries/US', $country->url);
        self::assertSame(
            'https://voice.twilio.com/v1/DialingPermissions/Countries/US/HighRiskSpecialPrefixes',
            $country->links['high_risk_special_prefixes'] ?? null,
        );
    }

    public function testDialingPermissionsListsDecodeContentAndMeta(): void
    {
        $countries = VoiceV1DialingPermissionsCountryList::fromArray([
            'content' => [['iso_code' => 'US']],
            'meta' => ['page' => 0, 'page_size' => 50, 'next_page_url' => null, 'key' => 'content'],
        ]);
        $prefixes = VoiceV1DialingPermissionsHrsPrefixList::fromArray([
            'content' => [['prefix' => '+1888']],
            'meta' => ['page' => 1, 'page_size' => 1, 'next_page_url' => null, 'key' => 'content'],
        ]);

        self::assertCount(1, $countries->content);
        self::assertSame('US', $countries->content[0]->isoCode);
        self::assertSame(0, $countries->meta->page);
        self::assertCount(1, $prefixes->content);
        self::assertSame('+1888', $prefixes->content[0]->prefix);
        self::assertSame(1, $prefixes->meta->page);
    }

    public function testDialingPermissionsBulkUpdateDecodesResult(): void
    {
        $result = VoiceV1DialingPermissionsCountryBulkUpdate::fromArray([
            'update_count' => 2,
            'update_request' => '[{"iso_code":"US"}]',
        ]);

        self::assertSame(2, $result->updateCount);
        self::assertSame('[{"iso_code":"US"}]', $result->updateRequest);
    }

    public function testSipDomainRecordingDecodesModeAndTrim(): void
    {
        $recording = SipDomainRecording::fromArray([
            'mode' => 'record-from-answer-dual',
            'trim' => 'do-not-trim',
        ]);

        self::assertSame('record-from-answer-dual', $recording->mode);
        self::assertSame('do-not-trim', $recording->trim);
    }

    public function testCallAndSipDomainDecodeTheirCurrentFields(): void
    {
        $call = Call::fromArray(['stir_verstat' => 'TN-Validation-Passed-A']);
        $domain = SipDomain::fromArray([
            'transfer_caller_id' => 'from-transferor',
            'transfer_mode' => 'sip-only',
        ]);

        self::assertSame('TN-Validation-Passed-A', $call->stirVerstat);
        self::assertSame('from-transferor', $domain->transferCallerId);
        self::assertSame('sip-only', $domain->transferMode);
    }
}
