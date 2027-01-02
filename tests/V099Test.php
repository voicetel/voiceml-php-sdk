<?php

declare(strict_types=1);

namespace VoiceML\Tests;

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;
use VoiceML\Client;
use VoiceML\Exception\ConfigurationException;
use VoiceML\Exception\ValidationException;
use VoiceML\Model\Application;
use VoiceML\Model\CreateConversationsV1ConversationRequest;
use VoiceML\Model\CreateIncomingPhoneNumberRequest;
use VoiceML\Model\CreateMessagingServiceRequest;
use VoiceML\Model\CreateParticipantRequest;
use VoiceML\Model\CreateQueueRequest;
use VoiceML\Model\CreateTypedIncomingPhoneNumberRequest;
use VoiceML\Model\PricingPhoneNumberCountry;
use VoiceML\Model\SipRegistration;
use VoiceML\Model\SipRegistrationContact;
use VoiceML\Model\StartRecordingRequest;
use VoiceML\Model\UpdateAccountRequest;
use VoiceML\Model\UpdateConferenceRequest;
use VoiceML\Model\UpdateIncomingPhoneNumberRequest;
use VoiceML\Model\UpdateMessagingServiceRequest;
use VoiceML\Model\UpdateParticipantRequest;
use VoiceML\RequestRules;
use VoiceML\Transport;

/**
 * The 0.9.9 public contract: participant/conference fields, the typed
 * IncomingPhoneNumber bodies, the RetentionBackupEnabled / AdvancedOptOut
 * extensions, Page/PageToken on the v1/v2 lists, RequestedChannels,
 * Idempotency-Key, the REST recording-create Trim field, and nullable
 * response fields.
 */
final class V099Test extends TestCase
{
    private const ACCOUNT_SID = 'AC' . '00000000000000000000000000000001';
    private const CONF = 'CF' . '00000000000000000000000000000002';
    private const CALL = 'CA' . '00000000000000000000000000000003';

    /**
     * Fixture schemas whose SDK model has a different class name.
     */
    private const MODEL_ALIASES = [
        'Media' => 'MessageMedia',
        'MediaList' => 'MessageMediaList',
        'MonitorV1Alert' => 'MonitorAlert',
        // The Auth/Calls and Auth/Registrations mappings decode into the same
        // models as the historical mapping endpoints.
        'SipAuthDomainMapping' => 'SipDomainMapping',
        'SipAuthDomainMappingList' => 'SipCredentialListMappingList',
    ];

    /** @var list<array<string,mixed>> */
    private array $history = [];

    /** @return array<string,mixed> */
    private static function spec(): array
    {
        /** @var array<string,mixed> $spec */
        $spec = json_decode(
            (string) file_get_contents(__DIR__ . '/fixtures/voiceml-openapi.json'),
            true,
            flags: JSON_THROW_ON_ERROR,
        );

        return $spec;
    }

    /** @param list<Response> $responses */
    private function client(array $responses, ?string $idempotencyKey = null): Client
    {
        $this->history = [];
        $stack = HandlerStack::create(new MockHandler($responses));
        $stack->push(Middleware::history($this->history));

        return new Client(
            accountSid: self::ACCOUNT_SID,
            apiKey: 'test-api-key',
            httpClient: new GuzzleClient(['handler' => $stack, 'http_errors' => false]),
            maxRetries: 0,
            idempotencyKey: $idempotencyKey,
        );
    }

    private static function ok(string $body = '{}'): Response
    {
        return new Response(200, ['Content-Type' => 'application/json'], $body);
    }

    private function request(int $index = 0): RequestInterface
    {
        $request = $this->history[$index]['request'] ?? null;
        self::assertInstanceOf(RequestInterface::class, $request);

        return $request;
    }

    /** @return array<string,string|list<string>> */
    private function form(int $index = 0): array
    {
        $out = [];
        foreach (explode('&', (string) $this->request($index)->getBody()) as $pair) {
            if ($pair === '') {
                continue;
            }
            [$key, $value] = array_map('urldecode', explode('=', $pair, 2) + [1 => '']);
            if (isset($out[$key])) {
                $out[$key] = array_merge((array) $out[$key], [$value]);
            } else {
                $out[$key] = $value;
            }
        }

        return $out;
    }

    /** @return list<string> */
    private static function bodyProperties(string $path, string $method = 'post'): array
    {
        $spec = self::spec();
        $schema = $spec['paths'][$path][$method]['requestBody']['content']['application/x-www-form-urlencoded']['schema'];
        if (isset($schema['$ref'])) {
            $schema = $spec['components']['schemas'][substr($schema['$ref'], strlen('#/components/schemas/'))];
        }

        return array_keys($schema['properties']);
    }

    public function testFixtureIsTheCanonicalCurrentDocument(): void
    {
        $raw = (string) file_get_contents(__DIR__ . '/fixtures/voiceml-openapi.json');
        self::assertSame('8bbf111270a6b96bef207a575af55cb628ae8202ba4e83ef6baa8f373e0970fc', hash('sha256', $raw));
        $spec = self::spec();
        self::assertSame('0.9.25', $spec['info']['version']);

        $balance = $spec['paths']['/2010-04-01/Accounts/{AccountSid}/Balance.json']['get'];
        self::assertStringContainsString('carrier billing bridge', $balance['description']);
        $properties = $balance['responses']['200']['content']['application/json']['schema']['properties'];
        self::assertStringContainsString('fallback stub value 0.00', $properties['balance']['description']);
        self::assertStringContainsString('fallback stub value USD', $properties['currency']['description']);
    }

    // --- Conferences and participants ---

    public function testCreateParticipantSendsEveryNewField(): void
    {
        $client = $this->client([self::ok()]);
        $client->conferences->createParticipant(self::CONF, new CreateParticipantRequest(
            from: '+12025550100',
            to: '+12025550101',
            waitUrl: 'https://example.com/wait',
            waitMethod: 'GET',
            beep: 'onEnter',
            maxParticipants: 10,
            record: true,
            trim: 'do-not-trim',
            recordingChannels: 'dual',
            recordingTrack: 'inbound',
            recordingStatusCallback: 'https://example.com/rec',
            recordingStatusCallbackMethod: 'GET',
            conferenceRecord: 'record-from-start',
            conferenceTrim: 'trim-silence',
            conferenceRecordingStatusCallback: 'https://example.com/crec',
            conferenceRecordingStatusCallbackMethod: 'POST',
            conferenceRecordingStatusCallbackEvent: ['in-progress', 'completed'],
            machineDetection: 'DetectMessageEnd',
            machineDetectionTimeout: 30,
            machineDetectionSpeechThreshold: 2400,
            machineDetectionSpeechEndThreshold: 1200,
            machineDetectionSilenceTimeout: 5000,
            amdStatusCallback: 'https://example.com/amd',
            amdStatusCallbackMethod: 'POST',
        ));

        $form = $this->form();
        self::assertSame([
            'From' => '+12025550100',
            'To' => '+12025550101',
            'WaitUrl' => 'https://example.com/wait',
            'WaitMethod' => 'GET',
            'Beep' => 'onEnter',
            'MaxParticipants' => '10',
            'Record' => 'true',
            'Trim' => 'do-not-trim',
            'RecordingChannels' => 'dual',
            'RecordingTrack' => 'inbound',
            'RecordingStatusCallback' => 'https://example.com/rec',
            'RecordingStatusCallbackMethod' => 'GET',
            'ConferenceRecord' => 'record-from-start',
            'ConferenceTrim' => 'trim-silence',
            'ConferenceRecordingStatusCallback' => 'https://example.com/crec',
            'ConferenceRecordingStatusCallbackMethod' => 'POST',
            'ConferenceRecordingStatusCallbackEvent' => ['in-progress', 'completed'],
            'MachineDetection' => 'DetectMessageEnd',
            'MachineDetectionTimeout' => '30',
            'MachineDetectionSpeechThreshold' => '2400',
            'MachineDetectionSpeechEndThreshold' => '1200',
            'MachineDetectionSilenceTimeout' => '5000',
            'AmdStatusCallback' => 'https://example.com/amd',
            'AmdStatusCallbackMethod' => 'POST',
        ], $form);
        self::assertSame([], array_values(array_diff(
            array_keys($form),
            self::bodyProperties('/2010-04-01/Accounts/{AccountSid}/Conferences/{ConferenceSid}/Participants.json'),
        )));
    }

    public function testUpdateParticipantSendsAnnounceHoldAndExitFields(): void
    {
        $client = $this->client([self::ok()]);
        $client->conferences->updateParticipant(self::CONF, self::CALL, new UpdateParticipantRequest(
            announceUrl: 'https://example.com/announce',
            announceMethod: 'GET',
            holdUrl: 'https://example.com/hold',
            holdMethod: 'POST',
            beepOnExit: false,
            endConferenceOnExit: true,
        ));

        self::assertSame(
            '/2010-04-01/Accounts/' . self::ACCOUNT_SID . '/Conferences/' . self::CONF . '/Participants/' . self::CALL . '.json',
            $this->request()->getUri()->getPath(),
        );
        self::assertSame([
            'AnnounceUrl' => 'https://example.com/announce',
            'AnnounceMethod' => 'GET',
            'HoldUrl' => 'https://example.com/hold',
            'HoldMethod' => 'POST',
            'BeepOnExit' => 'false',
            'EndConferenceOnExit' => 'true',
        ], $this->form());
    }

    public function testConferenceUpdateStatusIsOptional(): void
    {
        $spec = self::spec();
        $schema = $spec['paths']['/2010-04-01/Accounts/{AccountSid}/Conferences/{Sid}.json']['post']
            ['requestBody']['content']['application/x-www-form-urlencoded']['schema'];
        self::assertArrayNotHasKey('required', $schema);

        $client = $this->client([self::ok(), self::ok(), self::ok()]);
        $client->conferences->update(self::CONF, new UpdateConferenceRequest(
            announceUrl: 'https://example.com/announce',
            announceMethod: 'POST',
        ));
        self::assertSame(['AnnounceUrl' => 'https://example.com/announce', 'AnnounceMethod' => 'POST'], $this->form(0));
        self::assertSame('POST', $this->request(0)->getMethod());

        $client->conferences->update(self::CONF, new UpdateConferenceRequest(status: 'completed'));
        self::assertSame(['Status' => 'completed'], $this->form(1));

        $client->conferences->end(self::CONF);
        self::assertSame(['Status' => 'completed'], $this->form(2));
    }

    // --- IncomingPhoneNumbers, accounts, messaging services, queues ---

    public function testTypedIncomingPhoneNumberCreatesSendTheFullBody(): void
    {
        $client = $this->client([self::ok(), self::ok(), self::ok()]);
        $body = new CreateTypedIncomingPhoneNumberRequest(
            phoneNumber: '+12025550100',
            voiceUrl: 'https://example.com/voice',
            voiceMethod: 'POST',
            voiceFallbackUrl: 'https://example.com/vfb',
            voiceFallbackMethod: 'GET',
            smsUrl: 'https://example.com/sms',
            smsMethod: 'POST',
            smsFallbackUrl: 'https://example.com/sfb',
            smsFallbackMethod: 'GET',
            smsApplicationSid: 'AP' . str_repeat('a', 32),
            voiceApplicationSid: 'AP' . str_repeat('b', 32),
            statusCallback: 'https://example.com/status',
            statusCallbackMethod: 'POST',
            voiceCallerIdLookup: true,
        );
        $client->incomingPhoneNumbers->createLocal($body);
        $client->incomingPhoneNumbers->createMobile($body);
        $client->incomingPhoneNumbers->createTollFree($body);

        $expected = [
            'PhoneNumber' => '+12025550100',
            'VoiceUrl' => 'https://example.com/voice',
            'VoiceMethod' => 'POST',
            'VoiceFallbackUrl' => 'https://example.com/vfb',
            'VoiceFallbackMethod' => 'GET',
            'SmsUrl' => 'https://example.com/sms',
            'SmsMethod' => 'POST',
            'SmsFallbackUrl' => 'https://example.com/sfb',
            'SmsFallbackMethod' => 'GET',
            'SmsApplicationSid' => 'AP' . str_repeat('a', 32),
            'VoiceApplicationSid' => 'AP' . str_repeat('b', 32),
            'StatusCallback' => 'https://example.com/status',
            'StatusCallbackMethod' => 'POST',
            'VoiceCallerIdLookup' => 'true',
        ];
        foreach (['Local', 'Mobile', 'TollFree'] as $i => $type) {
            self::assertStringEndsWith('/IncomingPhoneNumbers/' . $type . '.json', $this->request($i)->getUri()->getPath());
            self::assertSame($expected, $this->form($i));
            $props = self::bodyProperties('/2010-04-01/Accounts/{AccountSid}/IncomingPhoneNumbers/' . $type . '.json');
            sort($props);
            $sent = array_keys($expected);
            sort($sent);
            self::assertSame($props, $sent, $type . ' must expose every declared body field');
        }
    }

    public function testVoiceCallerIdLookupOnIncomingPhoneNumberCreateAndUpdate(): void
    {
        $client = $this->client([self::ok(), self::ok()]);
        $client->incomingPhoneNumbers->create(new CreateIncomingPhoneNumberRequest(
            phoneNumber: '+12025550100',
            voiceCallerIdLookup: false,
        ));
        $client->incomingPhoneNumbers->update('PN' . str_repeat('c', 32), new UpdateIncomingPhoneNumberRequest(
            voiceCallerIdLookup: true,
        ));

        self::assertSame(['PhoneNumber' => '+12025550100', 'VoiceCallerIdLookup' => 'false'], $this->form(0));
        self::assertSame(['VoiceCallerIdLookup' => 'true'], $this->form(1));
    }

    public function testAccountUpdateSendsRetentionBackupEnabled(): void
    {
        $client = $this->client([self::ok()]);
        $client->accounts->update(null, new UpdateAccountRequest(retentionBackupEnabled: true));

        self::assertSame(['RetentionBackupEnabled' => 'true'], $this->form());
        self::assertContains(
            'RetentionBackupEnabled',
            self::bodyProperties('/2010-04-01/Accounts/{Sid}.json'),
        );
    }

    public function testMessagingServiceCreateAndUpdateSendAdvancedOptOut(): void
    {
        $client = $this->client([self::ok(), self::ok()]);
        $client->messagingV1->services->create(new CreateMessagingServiceRequest(
            friendlyName: 'alerts',
            advancedOptOut: true,
        ));
        $client->messagingV1->services->update('MG' . str_repeat('d', 32), new UpdateMessagingServiceRequest(
            advancedOptOut: false,
        ));

        self::assertSame('messaging.voicetel.com', $this->request(0)->getUri()->getHost());
        self::assertSame(['FriendlyName' => 'alerts', 'AdvancedOptOut' => 'true'], $this->form(0));
        self::assertSame(['AdvancedOptOut' => 'false'], $this->form(1));
        self::assertContains('AdvancedOptOut', self::bodyProperties('/v1/Services'));
        self::assertContains('AdvancedOptOut', self::bodyProperties('/v1/Services/{ChatServiceSid}'));
    }

    public function testQueueMaxSizeMatchesTheDeclaredRange(): void
    {
        $spec = self::spec();
        $create = $spec['paths']['/2010-04-01/Accounts/{AccountSid}/Queues.json']['post']
            ['requestBody']['content']['application/x-www-form-urlencoded']['schema']['properties']['MaxSize'];
        self::assertSame(1, $create['minimum']);
        self::assertSame(5000, $create['maximum']);

        $client = $this->client([self::ok()]);
        $client->queues->create(new CreateQueueRequest(friendlyName: 'support', maxSize: 5000));
        self::assertSame(['FriendlyName' => 'support', 'MaxSize' => '5000'], $this->form());
    }

    // --- Recordings ---

    public function testRecordingAudioSendsRequestedChannels(): void
    {
        $client = $this->client([
            new Response(200, ['Content-Type' => 'audio/x-wav'], 'RIFF'),
            new Response(200, ['Content-Type' => 'audio/x-wav'], 'RIFF'),
        ]);
        $sid = 'RE' . str_repeat('e', 32);
        $audio = $client->recordings->getAudio($sid, requestedChannels: 2);
        $client->recordings->getAudio($sid);

        self::assertSame('RIFF', $audio->content);
        self::assertSame('/2010-04-01/Accounts/' . self::ACCOUNT_SID . '/Recordings/' . $sid . '.wav', $this->request(0)->getUri()->getPath());
        self::assertSame('RequestedChannels=2', $this->request(0)->getUri()->getQuery());
        self::assertSame('', $this->request(1)->getUri()->getQuery());
    }

    public function testRecordingCreateDeclaresTrimAsAnOpenStringDefaultingToDoNotTrim(): void
    {
        $schema = self::spec()['paths']['/2010-04-01/Accounts/{AccountSid}/Calls/{CallSid}/Recordings.json']['post']
            ['requestBody']['content']['application/x-www-form-urlencoded']['schema'];
        self::assertSame('do-not-trim', $schema['properties']['Trim']['default']);
        self::assertSame('string', $schema['properties']['Trim']['type']);
        self::assertArrayNotHasKey('enum', $schema['properties']['Trim']);
    }

    public function testStartRecordingSendsTrimAndExposesEveryDeclaredField(): void
    {
        $client = $this->client([self::ok()]);
        $client->calls->startRecording(self::CALL, new StartRecordingRequest(
            trim: 'trim-silence',
        ));

        $form = $this->form();
        self::assertSame(['Trim' => 'trim-silence'], $form);
        self::assertSame([], array_values(array_diff(
            array_keys($form),
            self::bodyProperties('/2010-04-01/Accounts/{AccountSid}/Calls/{CallSid}/Recordings.json'),
        )));
        self::assertSame(
            ['PlayBeep', 'RecordingChannels', 'RecordingMaxDuration', 'RecordingStatusCallback',
                'RecordingStatusCallbackEvent', 'RecordingStatusCallbackMethod', 'RecordingTrack', 'Trim'],
            self::bodyProperties('/2010-04-01/Accounts/{AccountSid}/Calls/{CallSid}/Recordings.json'),
        );
    }

    public function testStartRecordingSendsEveryFieldIncludingTrim(): void
    {
        $client = $this->client([self::ok()]);
        $client->calls->startRecording(self::CALL, new StartRecordingRequest(
            recordingMaxDuration: 60,
            recordingChannels: 'dual',
            recordingTrack: 'inbound',
            playBeep: true,
            recordingStatusCallback: 'https://example.com/rec',
            recordingStatusCallbackMethod: 'POST',
            recordingStatusCallbackEvent: 'completed',
            trim: 'do-not-trim',
        ));

        self::assertSame([
            'RecordingMaxDuration' => '60',
            'RecordingChannels' => 'dual',
            'RecordingTrack' => 'inbound',
            'PlayBeep' => 'true',
            'RecordingStatusCallback' => 'https://example.com/rec',
            'RecordingStatusCallbackMethod' => 'POST',
            'RecordingStatusCallbackEvent' => 'completed',
            'Trim' => 'do-not-trim',
        ], $this->form());
    }

    // --- Page / PageToken on v1 and v2 lists ---

    /** @return iterable<string,array{string}> */
    public static function pagedListProvider(): iterable
    {
        foreach ([
            '/v1/Alerts', '/v1/ByocTrunks', '/v1/Configuration/Addresses', '/v1/ConnectionPolicies',
            '/v1/ConnectionPolicies/NY1/Targets', '/v1/Conversations', '/v1/Conversations/CH1/Messages',
            '/v1/Conversations/CH1/Messages/IM1/Receipts', '/v1/Conversations/CH1/Participants',
            '/v1/Conversations/CH1/Webhooks', '/v1/Credentials', '/v1/IpRecords', '/v1/Messaging/Countries',
            '/v1/ParticipantConversations', '/v1/PhoneNumbers/Countries', '/v1/Roles', '/v1/Services',
            '/v1/Services/IS1/Bindings', '/v1/Services/IS1/Conversations', '/v1/Services/IS1/Conversations/CH1/Messages',
            '/v1/Services/IS1/Conversations/CH1/Messages/IM1/Receipts', '/v1/Services/IS1/Conversations/CH1/Participants',
            '/v1/Services/IS1/Conversations/CH1/Webhooks', '/v1/Services/IS1/ParticipantConversations',
            '/v1/Services/IS1/Roles', '/v1/Services/IS1/Users', '/v1/Services/IS1/Users/US1/Conversations',
            '/v1/SourceIpMappings', '/v1/Users', '/v1/Users/US1/Conversations', '/v1/Voice/Countries',
            '/v2/Trunking/Countries', '/v2/Voice/Countries',
        ] as $path) {
            yield $path => [$path];
        }
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('pagedListProvider')]
    public function testPagedListsAcceptPageAndPageToken(string $path): void
    {
        RequestRules::validate('GET', $path, ['PageSize' => 50, 'Page' => 2, 'PageToken' => 'PT1'], null);
        $this->expectException(ValidationException::class);
        RequestRules::validate('GET', $path, ['Bogus' => '1'], null);
    }

    public function testPageAndPageTokenReachTheWire(): void
    {
        $client = $this->client([
            self::ok('{"conversations":[],"meta":{"page":2,"page_size":50,"next_page_url":null,"key":"conversations"}}'),
            self::ok('{"alerts":[],"meta":{"page":1,"page_size":10,"next_page_url":null,"key":"alerts"}}'),
        ]);
        $client->conversationsV1->conversations->list(['Page' => 2, 'PageToken' => 'PT1', 'PageSize' => 50]);
        $client->monitorAlerts->list(['LogLevel' => 'error', 'StartDate' => '2026-12-01', 'EndDate' => '2026-12-20', 'Page' => 1]);

        self::assertSame('Page=2&PageToken=PT1&PageSize=50', $this->request(0)->getUri()->getQuery());
        self::assertSame(
            'LogLevel=error&StartDate=2026-12-01&EndDate=2026-12-20&Page=1',
            $this->request(1)->getUri()->getQuery(),
        );
    }

    public function testQueryParameterTableMatchesTheFixture(): void
    {
        $spec = self::spec();
        $expected = [];
        foreach ($spec['paths'] as $path => $item) {
            if (!isset($item['get'])
                || (!str_starts_with($path, '/v1/') && !str_starts_with($path, '/v2/') && !str_contains($path, '/SIP/'))) {
                continue;
            }
            $names = [];
            foreach (array_merge($item['parameters'] ?? [], $item['get']['parameters'] ?? []) as $parameter) {
                if (isset($parameter['$ref'])) {
                    $parameter = $spec['components']['parameters'][substr($parameter['$ref'], strlen('#/components/parameters/'))];
                }
                if ($parameter['in'] === 'query') {
                    $names[] = $parameter['name'];
                }
            }
            $expected[$path] = $names;
        }
        // These canonical reads are not SDK operations in this source-only update.
        unset($expected['/v1/meeting-provider'], $expected['/v1/rtc-turn']);
        ksort($expected);
        $actual = RequestRules::QUERY_PARAMETERS;
        ksort($actual);

        self::assertSame($expected, $actual);
        self::assertNull(RequestRules::allowedQuery('/2010-04-01/Accounts/AC1/Calls.json'));
        self::assertSame([], RequestRules::allowedQuery('/v1/Unknown/Path'));
        self::assertSame(
            ['FriendlyName', 'Page', 'PageSize', 'PageToken'],
            RequestRules::allowedQuery('/2010-04-01/Accounts/AC1/SIP/Domains.json'),
        );
    }

    // --- Idempotency-Key ---

    public function testIdempotencyKeyIsDeclaredOptionalOnPosts(): void
    {
        $parameter = self::spec()['components']['parameters']['IdempotencyKey'];
        self::assertSame('header', $parameter['in']);
        self::assertSame('Idempotency-Key', $parameter['name']);
        self::assertFalse($parameter['required']);
    }

    public function testWithIdempotencyKeySendsTheHeaderOnPostsOnly(): void
    {
        $base = $this->client([self::ok(), self::ok(), self::ok(), self::ok()]);
        $keyed = $base->withIdempotencyKey('order-1234');

        self::assertNull($base->idempotencyKey());
        self::assertSame('order-1234', $keyed->idempotencyKey());
        self::assertSame($base->accountSid(), $keyed->accountSid());
        self::assertSame($base->baseUrl(), $keyed->baseUrl());

        $keyed->queues->create(new CreateQueueRequest(friendlyName: 'support'));
        $keyed->queues->get('QU' . str_repeat('f', 32));
        $keyed->conversationsV1->conversations->create(new CreateConversationsV1ConversationRequest(friendlyName: 'x'));
        $base->queues->create(new CreateQueueRequest(friendlyName: 'support'));

        self::assertSame('order-1234', $this->request(0)->getHeaderLine('Idempotency-Key'));
        self::assertFalse($this->request(1)->hasHeader('Idempotency-Key'));
        self::assertSame('conversations.voicetel.com', $this->request(2)->getUri()->getHost());
        self::assertSame('order-1234', $this->request(2)->getHeaderLine('Idempotency-Key'));
        self::assertFalse($this->request(3)->hasHeader('Idempotency-Key'));
    }

    public function testConstructorIdempotencyKeyAndTransportScoping(): void
    {
        $client = $this->client([self::ok()], idempotencyKey: 'client-wide');
        $client->queues->create(new CreateQueueRequest(friendlyName: 'support'));
        self::assertSame('client-wide', $this->request()->getHeaderLine('Idempotency-Key'));

        $transport = $client->transport();
        self::assertSame('client-wide', $transport->forBaseUrl('https://example.com')->idempotencyKey());
        self::assertSame('other', $transport->withIdempotencyKey('other')->idempotencyKey());
        self::assertSame('client-wide', $transport->idempotencyKey());
    }

    public function testEmptyIdempotencyKeyIsRefused(): void
    {
        $client = $this->client([]);
        $this->expectException(ConfigurationException::class);
        $client->withIdempotencyKey('');
    }

    public function testEmptyIdempotencyKeyIsRefusedByTheTransport(): void
    {
        $this->expectException(ConfigurationException::class);
        $this->client([])->transport()->withIdempotencyKey('');
    }

    // --- Response models ---

    public function testApplicationDecodesPublicApplicationConnectEnabled(): void
    {
        self::assertTrue(Application::fromArray(['public_application_connect_enabled' => true])->publicApplicationConnectEnabled);
        self::assertFalse(Application::fromArray(['public_application_connect_enabled' => false])->publicApplicationConnectEnabled);
        self::assertNull(Application::fromArray(['public_application_connect_enabled' => null])->publicApplicationConnectEnabled);
    }

    public function testPricingPhoneNumberCountryDecodesTheAllNullBody(): void
    {
        $country = PricingPhoneNumberCountry::fromArray([
            'country' => null,
            'iso_country' => null,
            'phone_number_prices' => null,
            'price_unit' => null,
            'url' => null,
        ]);
        self::assertNull($country->country);
        self::assertNull($country->isoCountry);
        self::assertNull($country->phoneNumberPrices);
        self::assertNull($country->priceUnit);
        self::assertNull($country->url);

        $full = PricingPhoneNumberCountry::fromArray([
            'country' => 'United States',
            'iso_country' => 'US',
            'phone_number_prices' => [['number_type' => 'local', 'base_price' => '1.15', 'current_price' => '1.15'], 'junk'],
            'price_unit' => 'USD',
            'url' => 'https://pricing.voicetel.com/v1/PhoneNumbers/Countries/US',
        ]);
        self::assertSame('US', $full->isoCountry);
        self::assertIsArray($full->phoneNumberPrices);
        self::assertCount(1, $full->phoneNumberPrices);
        self::assertSame([], PricingPhoneNumberCountry::fromArray(['phone_number_prices' => []])->phoneNumberPrices);
    }

    public function testSipRegistrationDecodesContactObjects(): void
    {
        $registration = SipRegistration::fromArray([
            'aor' => 'sip:alice@example.sip.voicetel.com',
            'username' => 'alice',
            'domain' => 'example.sip.voicetel.com',
            'domain_sid' => 'SD' . str_repeat('1', 32),
            'status' => 'registered',
            'contacts' => [
                [
                    'contact' => 'sip:alice@192.0.2.10:5060',
                    'registered' => true,
                    'expires_at' => 'Sun, 20 Dec 2026 12:00:00 +0000',
                    'received' => 'sip:192.0.2.10:5060',
                    'socket' => 'udp:198.51.100.1:5060',
                    'user_agent' => 'Phone/1.0',
                ],
                ['contact' => 'sip:alice@192.0.2.11', 'registered' => false, 'expires_at' => null,
                    'received' => null, 'socket' => null, 'user_agent' => null],
                'not-an-object',
            ],
        ]);

        self::assertCount(2, $registration->contacts);
        $first = $registration->contacts[0];
        self::assertInstanceOf(SipRegistrationContact::class, $first);
        self::assertSame('sip:alice@192.0.2.10:5060', $first->contact);
        self::assertTrue($first->registered);
        self::assertSame('Sun, 20 Dec 2026 12:00:00 +0000', $first->expiresAt);
        self::assertSame('sip:192.0.2.10:5060', $first->received);
        self::assertSame('udp:198.51.100.1:5060', $first->socket);
        self::assertSame('Phone/1.0', $first->userAgent);
        $second = $registration->contacts[1];
        self::assertFalse($second->registered);
        self::assertNull($second->expiresAt);
        self::assertNull($second->received);
        self::assertNull($second->socket);
        self::assertNull($second->userAgent);
        self::assertSame([], SipRegistration::fromArray([])->contacts);
    }

    /**
     * Every response property the fixture declares `[T, "null"]` must exist on
     * its model and decode `null` to `null`; a present value must round-trip.
     *
     * @return iterable<string,array{string,string,string}>
     */
    public static function nullableResponsePropertyProvider(): iterable
    {
        $spec = self::spec();
        foreach ($spec['components']['schemas'] as $name => $schema) {
            foreach ($schema['properties'] ?? [] as $property => $definition) {
                $type = $definition['type'] ?? null;
                if (!is_array($type) || !in_array('null', $type, true)) {
                    continue;
                }
                $class = 'VoiceML\\Model\\' . (self::MODEL_ALIASES[$name] ?? $name);
                $nonNull = array_values(array_diff($type, ['null']))[0] ?? 'string';
                $enum = array_values(array_filter($definition['enum'] ?? [], 'is_string'));
                yield $name . '.' . $property => [$class, $property, $enum !== [] ? 'enum:' . $enum[0] : $nonNull];
            }
        }
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('nullableResponsePropertyProvider')]
    public function testNullableResponsePropertiesDecodeNull(string $class, string $property, string $type): void
    {
        self::assertTrue(class_exists($class), $class . ' must exist');
        $camel = lcfirst(str_replace('_', '', ucwords($property, '_')));
        $reflection = new \ReflectionClass($class);
        $local = $reflection->hasProperty($camel) ? $camel : $property;
        self::assertTrue($reflection->hasProperty($local), $class . '::$' . $camel . ' must exist');
        $declared = $reflection->getProperty($local)->getType();
        self::assertNotNull($declared);
        self::assertTrue($declared->allowsNull(), $class . '::$' . $local . ' must be nullable');

        $decode = [$class, 'fromArray'];
        self::assertIsCallable($decode);
        $model = $decode([$property => null]);
        self::assertNull($model->{$local}, $class . '::$' . $local . ' must decode null');

        $sample = match ($type) {
            'boolean' => true,
            'integer' => 3,
            'number' => 1.5,
            'array' => [],
            'object' => [],
            default => str_starts_with($type, 'enum:') ? substr($type, 5) : 'value',
        };
        $present = $decode([$property => $sample]);
        self::assertNotNull($present->{$local}, $class . '::$' . $local . ' must decode a present value');
    }

    public function testTransportIsConstructibleWithAKey(): void
    {
        $client = $this->client([]);
        $transport = new Transport(
            new \VoiceML\ClientOptions(accountSid: self::ACCOUNT_SID, apiKey: 'k'),
            null,
            null,
            'direct',
        );
        self::assertSame('direct', $transport->idempotencyKey());
        self::assertNull($client->transport()->idempotencyKey());
    }
}
