<?php

declare(strict_types=1);

namespace VoiceML;

use VoiceML\Exception\ValidationException;

/** Validation for resources whose public options use associative arrays. */
final class RequestRules
{
    /**
     * Query parameters each `/v1`, `/v2` and `/SIP` GET operation declares in
     * the public OpenAPI document (tests/fixtures/voiceml-openapi.json).
     * `RequestRulesTest` regenerates this table from the fixture and fails on
     * any difference, so it cannot drift from the contract.
     */
    public const QUERY_PARAMETERS = [
        '/2010-04-01/Accounts/{AccountSid}/SIP/CredentialLists.json' => ['FriendlyName', 'Page', 'PageSize', 'PageToken'],
        '/2010-04-01/Accounts/{AccountSid}/SIP/CredentialLists/{CredentialListSid}/Credentials.json' => ['Page', 'PageSize', 'PageToken'],
        '/2010-04-01/Accounts/{AccountSid}/SIP/CredentialLists/{CredentialListSid}/Credentials/{Sid}.json' => [],
        '/2010-04-01/Accounts/{AccountSid}/SIP/CredentialLists/{Sid}.json' => [],
        '/2010-04-01/Accounts/{AccountSid}/SIP/Domains.json' => ['FriendlyName', 'Page', 'PageSize', 'PageToken'],
        '/2010-04-01/Accounts/{AccountSid}/SIP/Domains/{DomainSid}/Auth/Calls/CredentialListMappings.json' => ['Page', 'PageSize', 'PageToken'],
        '/2010-04-01/Accounts/{AccountSid}/SIP/Domains/{DomainSid}/Auth/Calls/CredentialListMappings/{Sid}.json' => [],
        '/2010-04-01/Accounts/{AccountSid}/SIP/Domains/{DomainSid}/Auth/Calls/IpAccessControlListMappings.json' => ['Page', 'PageSize', 'PageToken'],
        '/2010-04-01/Accounts/{AccountSid}/SIP/Domains/{DomainSid}/Auth/Calls/IpAccessControlListMappings/{Sid}.json' => [],
        '/2010-04-01/Accounts/{AccountSid}/SIP/Domains/{DomainSid}/Auth/Registrations/CredentialListMappings.json' => ['Page', 'PageSize', 'PageToken'],
        '/2010-04-01/Accounts/{AccountSid}/SIP/Domains/{DomainSid}/Auth/Registrations/CredentialListMappings/{Sid}.json' => [],
        '/2010-04-01/Accounts/{AccountSid}/SIP/Domains/{DomainSid}/CredentialListMappings.json' => ['Page', 'PageSize', 'PageToken'],
        '/2010-04-01/Accounts/{AccountSid}/SIP/Domains/{DomainSid}/CredentialListMappings/{Sid}.json' => [],
        '/2010-04-01/Accounts/{AccountSid}/SIP/Domains/{DomainSid}/IpAccessControlListMappings.json' => ['Page', 'PageSize', 'PageToken'],
        '/2010-04-01/Accounts/{AccountSid}/SIP/Domains/{DomainSid}/IpAccessControlListMappings/{Sid}.json' => [],
        '/2010-04-01/Accounts/{AccountSid}/SIP/Domains/{DomainSid}/MessageWaiting/{Username}.json' => [],
        '/2010-04-01/Accounts/{AccountSid}/SIP/Domains/{DomainSid}/Recording.json' => [],
        '/2010-04-01/Accounts/{AccountSid}/SIP/Domains/{Sid}.json' => [],
        '/2010-04-01/Accounts/{AccountSid}/SIP/IpAccessControlLists.json' => ['FriendlyName', 'Page', 'PageSize', 'PageToken'],
        '/2010-04-01/Accounts/{AccountSid}/SIP/IpAccessControlLists/{IpAccessControlListSid}/IpAddresses.json' => ['FriendlyName', 'Page', 'PageSize', 'PageToken'],
        '/2010-04-01/Accounts/{AccountSid}/SIP/IpAccessControlLists/{IpAccessControlListSid}/IpAddresses/{Sid}.json' => [],
        '/2010-04-01/Accounts/{AccountSid}/SIP/IpAccessControlLists/{Sid}.json' => [],
        '/2010-04-01/Accounts/{AccountSid}/SIP/Registrations.json' => ['Page', 'PageSize', 'PageToken'],
        '/v1/Alerts' => ['LogLevel', 'StartDate', 'EndDate', 'PageSize', 'Page', 'PageToken'],
        '/v1/Alerts/{Sid}' => [],
        '/v1/Assistants' => ['PageSize', 'Page', 'PageToken'],
        '/v1/Assistants/{id}' => [],
        '/v1/Assistants/{id}/Feedbacks' => ['PageSize'],
        '/v1/Assistants/{id}/Knowledge' => ['PageSize'],
        '/v1/Assistants/{id}/Tools' => ['PageSize'],
        '/v1/ByocTrunks' => ['PageSize', 'Page', 'PageToken'],
        '/v1/ByocTrunks/{Sid}' => [],
        '/v1/Configuration' => [],
        '/v1/Configuration/Addresses' => ['PageSize', 'Page', 'PageToken'],
        '/v1/Configuration/Addresses/{Sid}' => [],
        '/v1/Configuration/Webhooks' => [],
        '/v1/ConnectionPolicies' => ['PageSize', 'Page', 'PageToken'],
        '/v1/ConnectionPolicies/{ConnectionPolicySid}' => [],
        '/v1/ConnectionPolicies/{ConnectionPolicySid}/Targets' => ['PageSize', 'Page', 'PageToken'],
        '/v1/ConnectionPolicies/{ConnectionPolicySid}/Targets/{Sid}' => [],
        '/v1/Conversations' => ['PageSize', 'Page', 'PageToken'],
        '/v1/Conversations/{ConversationSid}' => [],
        '/v1/Conversations/{ConversationSid}/Messages' => ['PageSize', 'Page', 'PageToken'],
        '/v1/Conversations/{ConversationSid}/Messages/{MessageSid}' => [],
        '/v1/Conversations/{ConversationSid}/Messages/{MessageSid}/ChannelMetadata' => [],
        '/v1/Conversations/{ConversationSid}/Messages/{MessageSid}/Receipts' => ['PageSize', 'Page', 'PageToken'],
        '/v1/Conversations/{ConversationSid}/Messages/{MessageSid}/Receipts/{Sid}' => [],
        '/v1/Conversations/{ConversationSid}/Participants' => ['PageSize', 'Page', 'PageToken'],
        '/v1/Conversations/{ConversationSid}/Participants/{ParticipantSid}' => [],
        '/v1/Conversations/{ConversationSid}/Webhooks' => ['PageSize', 'Page', 'PageToken'],
        '/v1/Conversations/{ConversationSid}/Webhooks/{WebhookSid}' => [],
        '/v1/Credentials' => ['PageSize', 'Page', 'PageToken'],
        '/v1/Credentials/{Sid}' => [],
        '/v1/DialingPermissions/Countries' => ['IsoCode', 'Continent', 'CountryCode', 'LowRiskNumbersEnabled', 'HighRiskSpecialNumbersEnabled', 'HighRiskTollfraudNumbersEnabled', 'PageSize', 'Page', 'PageToken'],
        '/v1/DialingPermissions/Countries/{IsoCode}' => [],
        '/v1/DialingPermissions/Countries/{IsoCode}/HighRiskSpecialPrefixes' => ['PageSize', 'Page', 'PageToken'],
        '/v1/Exports/Calls/Days' => [],
        '/v1/Exports/Calls/Days/{Day}' => [],
        '/v1/IpRecords' => ['PageSize', 'Page', 'PageToken'],
        '/v1/IpRecords/{Sid}' => [],
        '/v1/Knowledge' => ['AssistantId', 'PageSize'],
        '/v1/Knowledge/{id}' => [],
        '/v1/Knowledge/{id}/Chunks' => ['PageSize'],
        '/v1/Knowledge/{id}/Status' => [],
        '/v1/Messaging/Countries' => ['PageSize', 'Page', 'PageToken'],
        '/v1/Messaging/Countries/{IsoCountry}' => [],
        '/v1/ParticipantConversations' => ['Identity', 'Address', 'PageSize', 'Page', 'PageToken'],
        '/v1/PhoneNumbers/Countries' => ['PageSize', 'Page', 'PageToken'],
        '/v1/PhoneNumbers/Countries/{IsoCountry}' => [],
        '/v1/Policies' => ['ToolId', 'KnowledgeId', 'PageSize'],
        '/v1/Roles' => ['PageSize', 'Page', 'PageToken'],
        '/v1/Roles/{Sid}' => [],
        '/v1/Services' => ['PageSize', 'Page', 'PageToken'],
        '/v1/Services/{ChatServiceSid}' => [],
        '/v1/Services/{ChatServiceSid}/Bindings' => ['BindingType', 'Identity', 'PageSize', 'Page', 'PageToken'],
        '/v1/Services/{ChatServiceSid}/Bindings/{Sid}' => [],
        '/v1/Services/{ChatServiceSid}/Configuration' => [],
        '/v1/Services/{ChatServiceSid}/Configuration/Notifications' => [],
        '/v1/Services/{ChatServiceSid}/Configuration/Webhooks' => [],
        '/v1/Services/{ChatServiceSid}/Conversations' => ['PageSize', 'Page', 'PageToken'],
        '/v1/Services/{ChatServiceSid}/Conversations/{ConversationSid}' => [],
        '/v1/Services/{ChatServiceSid}/Conversations/{ConversationSid}/Messages' => ['PageSize', 'Page', 'PageToken'],
        '/v1/Services/{ChatServiceSid}/Conversations/{ConversationSid}/Messages/{MessageSid}' => [],
        '/v1/Services/{ChatServiceSid}/Conversations/{ConversationSid}/Messages/{MessageSid}/ChannelMetadata' => [],
        '/v1/Services/{ChatServiceSid}/Conversations/{ConversationSid}/Messages/{MessageSid}/Receipts' => ['PageSize', 'Page', 'PageToken'],
        '/v1/Services/{ChatServiceSid}/Conversations/{ConversationSid}/Messages/{MessageSid}/Receipts/{Sid}' => [],
        '/v1/Services/{ChatServiceSid}/Conversations/{ConversationSid}/Participants' => ['PageSize', 'Page', 'PageToken'],
        '/v1/Services/{ChatServiceSid}/Conversations/{ConversationSid}/Participants/{ParticipantSid}' => [],
        '/v1/Services/{ChatServiceSid}/Conversations/{ConversationSid}/Webhooks' => ['PageSize', 'Page', 'PageToken'],
        '/v1/Services/{ChatServiceSid}/Conversations/{ConversationSid}/Webhooks/{WebhookSid}' => [],
        '/v1/Services/{ChatServiceSid}/ParticipantConversations' => ['Identity', 'Address', 'PageSize', 'Page', 'PageToken'],
        '/v1/Services/{ChatServiceSid}/PhoneNumbers' => ['Page', 'PageSize'],
        '/v1/Services/{ChatServiceSid}/PhoneNumbers/{Sid}' => [],
        '/v1/Services/{ChatServiceSid}/Roles' => ['PageSize', 'Page', 'PageToken'],
        '/v1/Services/{ChatServiceSid}/Roles/{Sid}' => [],
        '/v1/Services/{ChatServiceSid}/Users' => ['PageSize', 'Page', 'PageToken'],
        '/v1/Services/{ChatServiceSid}/Users/{Sid}' => [],
        '/v1/Services/{ChatServiceSid}/Users/{UserSid}/Conversations' => ['PageSize', 'Page', 'PageToken'],
        '/v1/Services/{ChatServiceSid}/Users/{UserSid}/Conversations/{ConversationSid}' => [],
        '/v1/Sessions' => ['PageSize'],
        '/v1/Sessions/{id}' => [],
        '/v1/Sessions/{id}/Messages' => ['PageSize'],
        '/v1/Settings' => [],
        '/v1/SourceIpMappings' => ['PageSize', 'Page', 'PageToken'],
        '/v1/SourceIpMappings/{Sid}' => [],
        '/v1/Tools' => ['AssistantId', 'PageSize'],
        '/v1/Tools/{id}' => [],
        '/v1/Users' => ['PageSize', 'Page', 'PageToken'],
        '/v1/Users/{Sid}' => [],
        '/v1/Users/{Sid}/Conversations' => ['PageSize', 'Page', 'PageToken'],
        '/v1/Users/{Sid}/Conversations/{ConversationSid}' => [],
        '/v1/Voice/Countries' => ['PageSize', 'Page', 'PageToken'],
        '/v1/Voice/Countries/{IsoCountry}' => [],
        '/v1/Voice/Numbers/{Number}' => [],
        '/v2/Configurations/Recording' => ['pageSize', 'pageToken'],
        '/v2/Configurations/Recording/{IdOrUniqueName}' => [],
        '/v2/PhoneNumbers/{PhoneNumber}' => [],
        '/v2/SipDomains/{SipDomain}' => [],
        '/v2/Trunking/Countries' => ['PageSize', 'Page', 'PageToken'],
        '/v2/Trunking/Countries/{IsoCountry}' => [],
        '/v2/Trunking/Numbers/{DestinationNumber}' => ['OriginationNumber'],
        '/v2/Voice/Countries' => ['PageSize', 'Page', 'PageToken'],
        '/v2/Voice/Countries/{IsoCountry}' => [],
        '/v2/Voice/Numbers/{DestinationNumber}' => ['OriginationNumber'],

    ];

    /**
     * @param array<string,mixed>|null $query
     * @param array<string,mixed>|null $form
     */
    public static function validate(string $method, string $path, ?array $query, ?array $form): void
    {
        if ($query !== null && $method === 'GET') {
            $allowed = self::allowedQuery($path);
            if ($allowed !== null) {
                self::keys($query, $allowed);
            }
        }
        if ($form === null) {
            return;
        }
        if (preg_match('~/SIP/Domains/[^/]+/MessageWaiting/[^/]+\.json$~', $path) === 1) {
            self::keys($form, ['NewMessages', 'OldMessages']);
        } elseif (preg_match('~/SIP/Domains(?:/[^/]+)?\.json$~', $path) === 1) {
            self::keys($form, ['DomainName', 'FriendlyName', 'VoiceUrl', 'VoiceMethod', 'VoiceFallbackUrl',
                'VoiceFallbackMethod', 'VoiceStatusCallbackUrl', 'VoiceStatusCallbackMethod', 'SipRegistration',
                'Secure', 'EmergencyCallingEnabled', 'ByocTrunkSid', 'EmergencyCallerSid',
                'TransferCallerId', 'TransferMode']);
        } elseif (preg_match('~/SIP/.+/IpAddresses/[^/]+\.json$~', $path) === 1) {
            self::keys($form, ['FriendlyName', 'IpAddress', 'CidrPrefixLength']);
        }
        foreach ($form as $key => $value) {
            if (($key === 'Method' || str_ends_with($key, 'Method')) && $value !== null
                && !in_array($value, ['GET', 'POST'], true) && $key !== 'PaymentMethod') {
                throw new ValidationException($key . ' must be GET or POST');
            }
        }
    }

    /**
     * The query parameters the public contract declares for a GET of `$path`
     * (a concrete request path), or null when the path is not one whose
     * associative-array query options are validated here.
     *
     * @return list<string>|null
     */
    public static function allowedQuery(string $path): ?array
    {
        if (!str_starts_with($path, '/v1/') && !str_starts_with($path, '/v2/') && !str_contains($path, '/SIP/')) {
            return null;
        }
        $best = null;
        $bestLiteral = -1;
        foreach (self::QUERY_PARAMETERS as $template => $names) {
            $pattern = '~^' . preg_replace('/\\\\\{[^}]+\\\\\}/', '[^/]+', preg_quote($template, '~')) . '$~';
            if (preg_match($pattern, $path) !== 1) {
                continue;
            }
            // A literal segment (`Members/Front.json`) outranks a parameter one.
            $literal = strlen((string) preg_replace('/\{[^}]+\}/', '', $template));
            if ($literal > $bestLiteral) {
                $best = $names;
                $bestLiteral = $literal;
            }
        }

        return $best ?? [];
    }

    /**
     * @param array<string,mixed> $values
     * @param list<string> $allowed
     */
    private static function keys(array $values, array $allowed): void
    {
        $unknown = array_diff(array_keys($values), $allowed);
        if ($unknown !== []) {
            throw new ValidationException('unknown request parameter(s): ' . implode(', ', $unknown));
        }
    }
}
