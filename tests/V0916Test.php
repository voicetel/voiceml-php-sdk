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
use VoiceML\Model\ConversationsV1ConversationMessageReceipt;
use VoiceML\Model\ConversationsV1ServiceConversationMessageReceipt;
use VoiceML\Model\CreateConversationsV1ConversationScopedWebhookRequest;
use VoiceML\Model\CreateConversationsV1ServiceConversationScopedWebhookRequest;
use VoiceML\Model\UpdateConversationsV1ConversationScopedWebhookRequest;
use VoiceML\Model\UpdateConversationsV1ServiceConversationScopedWebhookRequest;
use VoiceML\Model\UpdateConversationsV1ServiceUserConversationRequest;
use VoiceML\Version;

/** Focused wire and schema coverage for OpenAPI 0.9.14 through 0.9.16. */
final class V0916Test extends TestCase
{
    private const ACCOUNT_SID = 'AC00000000000000000000000000000001';
    private const CONVERSATION_SID = 'CH11111111111111111111111111111111';
    private const MESSAGE_SID = 'IM22222222222222222222222222222222';
    private const SERVICE_SID = 'IS33333333333333333333333333333333';
    private const USER_SID = 'US44444444444444444444444444444444';
    private const WEBHOOK_SID = 'WH55555555555555555555555555555555';
    private const HOST = 'https://conversations.voicetel.com';

    /** @var list<array<string,mixed>> */
    private array $history = [];

    /** @param list<Response> $responses */
    private function client(array $responses): Client
    {
        $this->history = [];
        $stack = HandlerStack::create(new MockHandler($responses));
        $stack->push(Middleware::history($this->history));

        return new Client(
            accountSid: self::ACCOUNT_SID,
            apiKey: 'test-api-key',
            httpClient: new GuzzleClient(['handler' => $stack, 'http_errors' => false]),
            maxRetries: 0,
        );
    }

    /** @param array<string,mixed> $body */
    private static function json(array $body, int $status = 200): Response
    {
        return new Response(
            $status,
            ['Content-Type' => 'application/json'],
            (string) json_encode($body, JSON_THROW_ON_ERROR),
        );
    }

    private function request(int $index): RequestInterface
    {
        $request = $this->history[$index]['request'] ?? null;
        self::assertInstanceOf(RequestInterface::class, $request);
        return $request;
    }

    /** @return array<string,list<string>> */
    private static function form(RequestInterface $request): array
    {
        $result = [];
        foreach (explode('&', (string) $request->getBody()) as $pair) {
            if ($pair === '') continue;
            [$key, $value] = array_pad(explode('=', $pair, 2), 2, '');
            $result[rawurldecode($key)][] = rawurldecode($value);
        }
        return $result;
    }

    public function testAccountChannelMetadataFetchUsesTypedResponse(): void
    {
        $client = $this->client([self::json([
            'conversation_sid' => self::CONVERSATION_SID,
            'message_sid' => self::MESSAGE_SID,
            'type' => 'whatsapp',
            'data' => ['message_status' => 'read'],
            'url' => 'https://conversations.voicetel.com/v1/Conversations/' . self::CONVERSATION_SID
                . '/Messages/' . self::MESSAGE_SID . '/ChannelMetadata',
        ])]);

        $metadata = $client->conversationsV1->conversations
            ->messages(self::CONVERSATION_SID)
            ->channelMetadata(self::MESSAGE_SID);

        $request = $this->request(0);
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            self::HOST . '/v1/Conversations/' . self::CONVERSATION_SID
                . '/Messages/' . self::MESSAGE_SID . '/ChannelMetadata',
            (string) $request->getUri(),
        );
        self::assertSame(self::CONVERSATION_SID, $metadata->conversationSid);
        self::assertSame(self::MESSAGE_SID, $metadata->messageSid);
        self::assertSame('whatsapp', $metadata->type);
        self::assertSame(['message_status' => 'read'], $metadata->data);
    }

    public function testServiceChannelMetadataFetchDecodesNullChatFields(): void
    {
        $client = $this->client([self::json([
            'conversation_sid' => self::CONVERSATION_SID,
            'message_sid' => self::MESSAGE_SID,
            'type' => null,
            'data' => null,
            'url' => null,
        ])]);

        $metadata = $client->conversationsV1->services->scope(self::SERVICE_SID)
            ->conversations->messages(self::CONVERSATION_SID)
            ->channelMetadata(self::MESSAGE_SID);

        $request = $this->request(0);
        self::assertSame('GET', $request->getMethod());
        self::assertSame(
            '/v1/Services/' . self::SERVICE_SID . '/Conversations/' . self::CONVERSATION_SID
                . '/Messages/' . self::MESSAGE_SID . '/ChannelMetadata',
            $request->getUri()->getPath(),
        );
        self::assertSame(self::HOST, $request->getUri()->getScheme() . '://' . $request->getUri()->getHost());
        self::assertNull($metadata->type);
        self::assertNull($metadata->data);
        self::assertNull($metadata->url);
    }

    public function testServiceUserConversationFetchUpdateAndDelete(): void
    {
        $response = [
            'account_sid' => self::ACCOUNT_SID,
            'chat_service_sid' => self::SERVICE_SID,
            'conversation_sid' => self::CONVERSATION_SID,
            'user_sid' => self::USER_SID,
            'conversation_state' => 'active',
            'notification_level' => 'default',
            'last_read_message_index' => 41,
        ];
        $updated = array_merge($response, [
            'notification_level' => 'muted',
            'last_read_message_index' => 42,
        ]);
        $client = $this->client([
            self::json($response),
            self::json($updated),
            self::json([], 204),
        ]);
        $conversations = $client->conversationsV1->services->scope(self::SERVICE_SID)
            ->users->conversations(self::USER_SID);

        $fetched = $conversations->fetch(self::CONVERSATION_SID);
        $modified = $conversations->update(
            self::CONVERSATION_SID,
            new UpdateConversationsV1ServiceUserConversationRequest(
                notificationLevel: 'muted',
                lastReadMessageIndex: 42,
                lastReadTimestamp: '2026-12-22T12:00:00Z',
            ),
        );
        $conversations->delete(self::CONVERSATION_SID);

        $path = '/v1/Services/' . self::SERVICE_SID . '/Users/' . self::USER_SID
            . '/Conversations/' . self::CONVERSATION_SID;
        self::assertSame('active', $fetched->conversationState);
        self::assertSame(41, $fetched->lastReadMessageIndex);
        self::assertSame('muted', $modified->notificationLevel);
        self::assertSame(42, $modified->lastReadMessageIndex);
        self::assertSame(['GET', 'POST', 'DELETE'], array_map(
            fn (int $index): string => $this->request($index)->getMethod(),
            [0, 1, 2],
        ));
        foreach ([0, 1, 2] as $index) {
            self::assertSame($path, $this->request($index)->getUri()->getPath());
            self::assertSame('conversations.voicetel.com', $this->request($index)->getUri()->getHost());
        }
        self::assertSame([
            'NotificationLevel' => ['muted'],
            'LastReadMessageIndex' => ['42'],
            'LastReadTimestamp' => ['2026-12-22T12:00:00Z'],
        ], self::form($this->request(1)));
    }

    public function testAccountWebhookCreateAndUpdateEncodeNewConfigurationFields(): void
    {
        $client = $this->client([self::json([], 201), self::json([])]);
        $webhooks = $client->conversationsV1->conversations->webhooks(self::CONVERSATION_SID);
        $webhooks->create(new CreateConversationsV1ConversationScopedWebhookRequest(
            target: 'webhook',
            configurationReplayAfter: 30,
            configurationFilters: ['onMessageAdded', 'onMessageUpdated'],
            configurationTriggers: ['hello', 'help'],
        ));
        $webhooks->update(self::WEBHOOK_SID, new UpdateConversationsV1ConversationScopedWebhookRequest(
            configurationReplayAfter: 0,
            configurationFilters: ['onMessageRemoved'],
            configurationTriggers: ['goodbye'],
        ));

        self::assertSame([
            'Target' => ['webhook'],
            'Configuration.ReplayAfter' => ['30'],
            'Configuration.Filters' => ['onMessageAdded', 'onMessageUpdated'],
            'Configuration.Triggers' => ['hello', 'help'],
        ], self::form($this->request(0)));
        self::assertSame([
            'Configuration.ReplayAfter' => ['0'],
            'Configuration.Filters' => ['onMessageRemoved'],
            'Configuration.Triggers' => ['goodbye'],
        ], self::form($this->request(1)));
        self::assertSame(
            '/v1/Conversations/' . self::CONVERSATION_SID . '/Webhooks/' . self::WEBHOOK_SID,
            $this->request(1)->getUri()->getPath(),
        );
    }

    public function testServiceWebhookCreateAndUpdateEncodeNewConfigurationFields(): void
    {
        $client = $this->client([self::json([], 201), self::json([])]);
        $webhooks = $client->conversationsV1->services->scope(self::SERVICE_SID)
            ->conversations->webhooks(self::CONVERSATION_SID);
        $webhooks->create(new CreateConversationsV1ServiceConversationScopedWebhookRequest(
            target: 'trigger',
            configurationReplayAfter: 15,
            configurationFilters: ['onMessageAdded'],
            configurationTriggers: ['start', 'stop'],
        ));
        $webhooks->update(self::WEBHOOK_SID, new UpdateConversationsV1ServiceConversationScopedWebhookRequest(
            configurationReplayAfter: 5,
            configurationFilters: ['onMessageUpdated'],
            configurationTriggers: ['restart'],
        ));

        self::assertSame(['15'], self::form($this->request(0))['Configuration.ReplayAfter']);
        self::assertSame(['onMessageAdded'], self::form($this->request(0))['Configuration.Filters']);
        self::assertSame(['start', 'stop'], self::form($this->request(0))['Configuration.Triggers']);
        self::assertSame(['5'], self::form($this->request(1))['Configuration.ReplayAfter']);
        self::assertSame(['onMessageUpdated'], self::form($this->request(1))['Configuration.Filters']);
        self::assertSame(['restart'], self::form($this->request(1))['Configuration.Triggers']);
        self::assertSame(
            '/v1/Services/' . self::SERVICE_SID . '/Conversations/' . self::CONVERSATION_SID
                . '/Webhooks/' . self::WEBHOOK_SID,
            $this->request(1)->getUri()->getPath(),
        );
    }

    public function testBothReceiptModelsDecodeNullStatus(): void
    {
        $account = ConversationsV1ConversationMessageReceipt::fromArray([
            'status' => null,
            'error_code' => 0,
        ]);
        $service = ConversationsV1ServiceConversationMessageReceipt::fromArray([
            'status' => null,
            'error_code' => 0,
        ]);

        self::assertNull($account->status);
        self::assertNull($service->status);
    }

    public function testConfigAddressListDecodesRequiredAddressConfigurations(): void
    {
        $client = $this->client([self::json([
            'address_configurations' => [[
                'sid' => 'IG66666666666666666666666666666666',
                'type' => 'sms',
                'address' => '+14155550100',
            ]],
            'meta' => ['page' => 0, 'page_size' => 50],
        ])]);

        $list = $client->conversationsV1->configuration->addresses->list();

        self::assertCount(1, $list->addressConfigurations);
        self::assertSame('IG66666666666666666666666666666666', $list->addressConfigurations[0]->sid);
    }

    public function testVendoredSpecDeclaresAllCurrentContracts(): void
    {
        $raw = (string) file_get_contents(__DIR__ . '/fixtures/voiceml-openapi.json');
        self::assertSame('c205ab88f6a5c0c87e91be1a92cfa1873145963c22f244277c674f076030ea00', hash('sha256', $raw));
        self::assertStringNotContainsString('__VOICEML_BASE_URL__', $raw);
        $spec = json_decode($raw, true, flags: JSON_THROW_ON_ERROR);
        self::assertSame('0.9.19', Version::VERSION);
        self::assertSame('0.9.19', $spec['info']['version']);
        self::assertSame('https://voiceml.voicetel.com', $spec['info']['contact']['url']);
        self::assertSame('https://voiceml.voicetel.com', $spec['servers'][0]['url']);
        self::assertCount(201, $spec['paths']);

        $operations = 0;
        $idempotencyOperations = 0;
        foreach ($spec['paths'] as $item) {
            foreach (['get', 'post', 'put', 'patch', 'delete'] as $method) {
                if (!isset($item[$method])) continue;
                ++$operations;
                $operation = $item[$method];
                foreach ($operation['parameters'] ?? [] as $parameter) {
                    if (($parameter['$ref'] ?? null) === '#/components/parameters/IdempotencyKey') {
                        ++$idempotencyOperations;
                        break;
                    }
                }
            }
        }
        self::assertSame(355, $operations);
        self::assertSame(55, $idempotencyOperations);

        $accountMetadata = '/v1/Conversations/{ConversationSid}/Messages/{MessageSid}/ChannelMetadata';
        $serviceMetadata = '/v1/Services/{ChatServiceSid}/Conversations/{ConversationSid}/Messages/{MessageSid}/ChannelMetadata';
        self::assertSame(
            'conversations.v1.conversations.messages.channelMetadata.fetch',
            $spec['paths'][$accountMetadata]['get']['operationId'],
        );
        self::assertSame(
            'conversations.v1.services.conversations.messages.channelMetadata.fetch',
            $spec['paths'][$serviceMetadata]['get']['operationId'],
        );
        self::assertSame(
            '#/components/schemas/ConversationsV1ConversationMessageChannelMetadata',
            $spec['paths'][$accountMetadata]['get']['responses']['200']['content']['application/json']['schema']['$ref'],
        );

        $userConversation = $spec['paths']['/v1/Services/{ChatServiceSid}/Users/{UserSid}/Conversations/{ConversationSid}'];
        self::assertSame('conversations.v1.services.users.userConversations.fetch', $userConversation['get']['operationId']);
        self::assertSame('conversations.v1.services.users.userConversations.update', $userConversation['post']['operationId']);
        self::assertSame('conversations.v1.services.users.userConversations.delete', $userConversation['delete']['operationId']);
        $form = $userConversation['post']['requestBody']['content']['application/x-www-form-urlencoded']['schema'];
        self::assertSame('integer', $form['properties']['LastReadMessageIndex']['type']);
        self::assertSame('string', $form['properties']['LastReadTimestamp']['type']);
        self::assertSame(['default', 'muted'], $form['properties']['NotificationLevel']['enum']);

        foreach ([
            ['/v1/Conversations/{ConversationSid}/Webhooks', 'post'],
            ['/v1/Conversations/{ConversationSid}/Webhooks/{WebhookSid}', 'post'],
            ['/v1/Services/{ChatServiceSid}/Conversations/{ConversationSid}/Webhooks', 'post'],
            ['/v1/Services/{ChatServiceSid}/Conversations/{ConversationSid}/Webhooks/{WebhookSid}', 'post'],
        ] as [$path, $method]) {
            $properties = $spec['paths'][$path][$method]['requestBody']['content']['application/x-www-form-urlencoded']['schema']['properties'];
            self::assertSame('array', $properties['Configuration.Filters']['type']);
            self::assertSame('string', $properties['Configuration.Filters']['items']['type']);
            self::assertSame('array', $properties['Configuration.Triggers']['type']);
            self::assertSame('string', $properties['Configuration.Triggers']['items']['type']);
            self::assertSame('integer', $properties['Configuration.ReplayAfter']['type']);
        }

        foreach (['ConversationsV1ConversationMessageReceipt', 'ConversationsV1ServiceConversationMessageReceipt'] as $name) {
            $status = $spec['components']['schemas'][$name]['properties']['status'];
            self::assertSame(['string', 'null'], $status['type']);
            self::assertContains(null, $status['enum']);
        }
        $addressList = $spec['components']['schemas']['ConversationsV1ConfigAddressList'];
        self::assertSame(['address_configurations', 'meta'], $addressList['required']);
        self::assertArrayHasKey('address_configurations', $addressList['properties']);
        self::assertArrayNotHasKey('addresses', $addressList['properties']);
    }
}
