<?php

declare(strict_types=1);

namespace VoiceML;

use GuzzleHttp\ClientInterface;
use VoiceML\Exception\ConfigurationException;
use VoiceML\Resource\AccountsResource;
use VoiceML\Resource\ApplicationsResource;
use VoiceML\Resource\AssistantsV1Resource;
use VoiceML\Resource\CallsResource;
use VoiceML\Resource\ConferencesResource;
use VoiceML\Resource\ConversationsV1Resource;
use VoiceML\Resource\DiagnosticsResource;
use VoiceML\Resource\ExportsResource;
use VoiceML\Resource\IncomingPhoneNumbersResource;
use VoiceML\Resource\KeysResource;
use VoiceML\Resource\MessagesResource;
use VoiceML\Resource\MessagingV1Resource;
use VoiceML\Resource\NotificationsResource;
use VoiceML\Resource\OutgoingCallerIdsResource;
use VoiceML\Resource\PricingResource;
use VoiceML\Resource\QueuesResource;
use VoiceML\Resource\RecordingsResource;
use VoiceML\Resource\RoutesV2Resource;
use VoiceML\Resource\SipResource;
use VoiceML\Resource\TranscriptionsResource;
use VoiceML\Resource\UsageRecordsResource;
use VoiceML\Resource\VoiceV1Resource;
use VoiceML\Resource\VoiceV2RecordingConfigurationsResource;
use VoiceML\Resource\MonitorAlertsResource;

/**
 * VoiceML client. Construct once per `{accountSid, apiKey}` pair and reuse.
 *
 * VoiceML uses HTTP Basic auth: the `accountSid` (Twilio-format `AC` + 32 hex) is the username
 * and `apiKey` is the password — the same HTTP Basic positions the Twilio PHP SDK uses, so
 * porting is a credential swap (VoiceML-issued AccountSid + API key; Twilio-issued
 * credentials do not work here).
 *
 * ```php
 * use VoiceML\Client;
 * use VoiceML\Model\CreateCallRequest;
 *
 * $client = new Client(accountSid: 'AC…', apiKey: '…');
 * $call = $client->calls->create(new CreateCallRequest(
 *     to: '+14155550100',
 *     from: '+14155550101',
 *     url: 'https://example.com/twiml',
 * ));
 * ```
 *
 * For drop-in compatibility with the Twilio PHP SDK's `$authToken` constructor argument,
 * the credential can also be passed as `authToken:` — it is treated as an alias for
 * `apiKey:`. Passing both raises {@see \VoiceML\Exception\ConfigurationException}.
 *
 * `idempotencyKey:` sends that `Idempotency-Key` header on every POST the client makes;
 * prefer a per-operation key with {@see Client::withIdempotencyKey()}.
 */
final class Client
{
    public readonly CallsResource $calls;
    public readonly ConferencesResource $conferences;
    public readonly QueuesResource $queues;
    public readonly ApplicationsResource $applications;
    public readonly RecordingsResource $recordings;
    public readonly IncomingPhoneNumbersResource $incomingPhoneNumbers;
    public readonly MessagesResource $messages;
    public readonly NotificationsResource $notifications;
    public readonly SipResource $sip;
    public readonly RoutesV2Resource $routesV2;
    public readonly VoiceV1Resource $voiceV1;
    public readonly VoiceV2RecordingConfigurationsResource $voiceV2RecordingConfigurations;
    public readonly ConversationsV1Resource $conversationsV1;
    public readonly MessagingV1Resource $messagingV1;
    public readonly PricingResource $pricing;
    public readonly AssistantsV1Resource $assistantsV1;
    public readonly DiagnosticsResource $diagnostics;
    public readonly AccountsResource $accounts;
    public readonly KeysResource $keys;
    public readonly OutgoingCallerIdsResource $outgoingCallerIds;
    public readonly TranscriptionsResource $transcriptions;
    public readonly ExportsResource $exports;
    public readonly UsageRecordsResource $usageRecords;
    public readonly MonitorAlertsResource $monitorAlerts;

    private readonly Transport $transport;
    private readonly ClientOptions $options;

    public function __construct(
        string $accountSid,
        #[\SensitiveParameter]
        ?string $apiKey = null,
        ?string $baseUrl = null,
        ?float $timeout = null,
        ?int $maxRetries = null,
        ?string $userAgent = null,
        ?ClientInterface $httpClient = null,
        #[\SensitiveParameter]
        ?string $authToken = null,
        ?string $messagingBaseUrl = null,
        ?string $conversationsBaseUrl = null,
        ?string $idempotencyKey = null,
    ) {
        if ($apiKey !== null && $authToken !== null) {
            throw new ConfigurationException(
                'pass only one of apiKey or authToken; authToken is an alias for apiKey'
            );
        }
        $resolvedKey = $apiKey ?? $authToken;
        if ($resolvedKey === null) {
            throw new ConfigurationException('apiKey (or authToken) is required');
        }

        $this->options = new ClientOptions(
            accountSid: $accountSid,
            apiKey: $resolvedKey,
            baseUrl: $baseUrl,
            timeout: $timeout,
            maxRetries: $maxRetries,
            userAgent: $userAgent,
            httpClient: $httpClient,
            messagingBaseUrl: $messagingBaseUrl,
            conversationsBaseUrl: $conversationsBaseUrl,
        );
        $this->transport = new Transport($this->options, null, null, $idempotencyKey);

        // Conversations and Messaging Service ride their own product subdomains
        // (conversations.voicetel.com / messaging.voicetel.com). The scoped
        // transports share the default transport's HTTP client. See {@see Hosts}.
        $conversationsTransport = $this->transport->forBaseUrl($this->options->conversationsBaseUrl);
        $messagingTransport = $this->transport->forBaseUrl($this->options->messagingBaseUrl);

        $this->calls = new CallsResource($this->transport);
        $this->conferences = new ConferencesResource($this->transport);
        $this->queues = new QueuesResource($this->transport);
        $this->applications = new ApplicationsResource($this->transport);
        $this->recordings = new RecordingsResource($this->transport);
        $this->incomingPhoneNumbers = new IncomingPhoneNumbersResource($this->transport);
        $this->messages = new MessagesResource($this->transport);
        $this->notifications = new NotificationsResource($this->transport);
        $this->sip = new SipResource($this->transport);
        $this->routesV2 = new RoutesV2Resource($this->transport);
        $this->voiceV1 = new VoiceV1Resource($this->transport);
        $this->voiceV2RecordingConfigurations = new VoiceV2RecordingConfigurationsResource($this->transport);
        $this->conversationsV1 = new ConversationsV1Resource($conversationsTransport);
        $this->messagingV1 = new MessagingV1Resource($messagingTransport);
        $this->pricing = new PricingResource($this->transport);
        $this->assistantsV1 = new AssistantsV1Resource($this->transport);
        $this->diagnostics = new DiagnosticsResource($this->transport);
        $this->accounts = new AccountsResource($this->transport);
        $this->keys = $this->accounts->keys;
        $this->outgoingCallerIds = new OutgoingCallerIdsResource($this->transport);
        $this->transcriptions = new TranscriptionsResource($this->transport);
        $this->exports = new ExportsResource($this->transport);
        $this->usageRecords = new UsageRecordsResource($this->transport);
        $this->monitorAlerts = new MonitorAlertsResource($this->transport);
    }

    /**
     * Construct from a {@see ClientOptions} value directly. Useful when the options object
     * is shared between multiple subsystems.
     */
    public static function fromOptions(ClientOptions $options): self
    {
        return new self(
            accountSid: $options->accountSid,
            apiKey: $options->apiKey,
            baseUrl: $options->baseUrl,
            timeout: $options->timeout,
            maxRetries: $options->maxRetries,
            userAgent: $options->userAgent,
            httpClient: $options->httpClient,
            messagingBaseUrl: $options->messagingBaseUrl,
            conversationsBaseUrl: $options->conversationsBaseUrl,
        );
    }

    /**
     * Return a new client whose every POST carries `Idempotency-Key: $key`.
     *
     * ```php
     * $call = $client->withIdempotencyKey('order-1234-call')->calls->create($request);
     * ```
     *
     * The original client is unchanged; the new one has the same options
     * (including an injected HTTP client). The server replays the first
     * 2xx/3xx/4xx response to a repeat POST with the same key and identical
     * body for up to 24 hours; reusing the key with a different body answers
     * 409 (error 20040). Keys are scoped to the account, so use one per logical
     * operation. The header alone does not make retries safe; the retry policy
     * is unchanged. See {@see Transport::withIdempotencyKey()}.
     *
     * @throws ConfigurationException when `$key` is empty.
     */
    public function withIdempotencyKey(string $key): self
    {
        return new self(
            accountSid: $this->options->accountSid,
            apiKey: $this->options->apiKey,
            baseUrl: $this->options->baseUrl,
            timeout: $this->options->timeout,
            maxRetries: $this->options->maxRetries,
            userAgent: $this->options->userAgent,
            httpClient: $this->options->httpClient,
            messagingBaseUrl: $this->options->messagingBaseUrl,
            conversationsBaseUrl: $this->options->conversationsBaseUrl,
            idempotencyKey: $key,
        );
    }

    /** The `Idempotency-Key` this client sends on POSTs, or null. */
    public function idempotencyKey(): ?string
    {
        return $this->transport->idempotencyKey();
    }

    public function accountSid(): string
    {
        return $this->options->accountSid;
    }

    public function baseUrl(): string
    {
        return $this->options->baseUrl;
    }

    public function transport(): Transport
    {
        return $this->transport;
    }

    /** @return array<string,mixed> */
    public function __debugInfo(): array
    {
        return ['accountSid' => $this->accountSid(), 'baseUrl' => $this->baseUrl(), 'apiKey' => '***'];
    }

    /** @return array<string,mixed> */
    public function __serialize(): array
    {
        return $this->__debugInfo();
    }
}
