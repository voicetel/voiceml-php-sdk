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
use VoiceML\Exception\NotFoundException;
use VoiceML\Exception\ValidationException;
use VoiceML\Model\VoiceV2RecordingCompositionPolicy;
use VoiceML\Model\VoiceV2RecordingConfigurationObject;
use VoiceML\Model\VoiceV2RecordingConfigurationRequest;
use VoiceML\Model\VoiceV2RecordingStatusCallback;
use VoiceML\Version;

/** Wire and fixture coverage for Voice v2 Recording Configurations (OpenAPI 0.9.21). */
final class V0921Test extends TestCase
{
    private const ID = 'voice_recordingconfiguration_01manqhpqnfa38k84en03gqd4b';
    private const ROOT = '/v2/Configurations/Recording';
    private const ITEM = self::ROOT . '/' . self::ID;

    /** @var list<array<string,mixed>> */
    private array $history = [];

    /** @param list<Response> $responses */
    private function client(array $responses): Client
    {
        $this->history = [];
        $stack = HandlerStack::create(new MockHandler($responses));
        $stack->push(Middleware::history($this->history));

        return new Client(
            accountSid: 'AC00000000000000000000000000000001',
            apiKey: 'test-api-key',
            httpClient: new GuzzleClient(['handler' => $stack, 'http_errors' => false]),
            maxRetries: 0,
        );
    }

    private function request(int $index = 0): RequestInterface
    {
        $request = $this->history[$index]['request'] ?? null;
        self::assertInstanceOf(RequestInterface::class, $request);
        return $request;
    }

    /** @return array<string,mixed> */
    private static function resourceJson(): array
    {
        return [
            'account_sid' => 'AC00000000000000000000000000000001',
            'configuration' => [
                'callRecordingStatusCallback' => ['events' => ['completed'], 'method' => 'POST', 'url' => 'https://example.com/cb'],
                'compositionPolicy' => ['channels' => 'mono', 'track' => null, 'trim' => 'do-not-trim'],
                'conferenceRecordingStatusCallback' => null,
                'configurationType' => 'Recording',
                'features' => null,
                'mediaTransformations' => null,
            ],
            'date_created' => '2026-12-25T04:32:00Z',
            'date_updated' => '2026-12-25T04:32:00Z',
            'description' => 'desc',
            'id' => self::ID,
            'unique_name' => 'my_cfg',
        ];
    }

    private static function jsonResponse(int $status, array $payload): Response
    {
        return new Response($status, ['Content-Type' => 'application/json'], (string) json_encode($payload, JSON_THROW_ON_ERROR));
    }

    public function testCreateWithTypedRequestPostsJsonAndDecodes(): void
    {
        $client = $this->client([self::jsonResponse(201, self::resourceJson())]);
        $req = new VoiceV2RecordingConfigurationRequest(
            configuration: new VoiceV2RecordingConfigurationObject(
                configurationType: 'Recording',
                compositionPolicy: new VoiceV2RecordingCompositionPolicy(channels: 'mono'),
                callRecordingStatusCallback: new VoiceV2RecordingStatusCallback(events: ['completed'], method: 'POST', url: 'https://example.com/cb'),
            ),
            description: 'desc',
            uniqueName: 'my_cfg',
        );
        $out = $client->voiceV2RecordingConfigurations->create($req);

        self::assertSame(self::ID, $out->id);
        self::assertSame('my_cfg', $out->uniqueName);
        self::assertSame('desc', $out->description);
        self::assertNotNull($out->configuration);
        self::assertSame('Recording', $out->configuration->configurationType);
        self::assertNotNull($out->configuration->compositionPolicy);
        self::assertSame('mono', $out->configuration->compositionPolicy->channels);
        self::assertNotNull($out->configuration->callRecordingStatusCallback);
        self::assertSame(['completed'], $out->configuration->callRecordingStatusCallback->events);

        $r = $this->request();
        self::assertSame('POST', $r->getMethod());
        self::assertSame('https://voiceml.voicetel.com' . self::ROOT, (string) $r->getUri());
        self::assertSame('', $r->getUri()->getQuery());
        self::assertStringContainsString('application/json', $r->getHeaderLine('Content-Type'));
        $body = json_decode((string) $r->getBody(), true, flags: JSON_THROW_ON_ERROR);
        self::assertSame(['configuration', 'description', 'unique_name'], array_keys($body));
        self::assertSame('my_cfg', $body['unique_name']);
        self::assertSame('Recording', $body['configuration']['configurationType']);
        self::assertSame('mono', $body['configuration']['compositionPolicy']['channels']);
        self::assertArrayNotHasKey('uniqueName', $body);
    }

    public function testCreateWithArrayBodySendsExactKeys(): void
    {
        $client = $this->client([self::jsonResponse(201, self::resourceJson())]);
        $client->voiceV2RecordingConfigurations->create([
            'configuration' => ['configurationType' => 'Recording'],
            'unique_name' => 'plain_arr',
        ]);
        $r = $this->request();
        self::assertSame('POST', $r->getMethod());
        $body = json_decode((string) $r->getBody(), true, flags: JSON_THROW_ON_ERROR);
        self::assertSame(['configuration' => ['configurationType' => 'Recording'], 'unique_name' => 'plain_arr'], $body);
    }

    public function testFetchByIdOrUniqueNameUsesExactItemRoute(): void
    {
        $client = $this->client([
            self::jsonResponse(200, self::resourceJson()),
            self::jsonResponse(200, self::resourceJson()),
        ]);
        $a = $client->voiceV2RecordingConfigurations->fetch(self::ID);
        $b = $client->voiceV2RecordingConfigurations->fetch('my_cfg');
        self::assertSame('my_cfg', $a->uniqueName);
        self::assertSame('my_cfg', $b->uniqueName);
        self::assertSame('GET', $this->request(0)->getMethod());
        self::assertSame(self::ITEM, $this->request(0)->getUri()->getPath());
        self::assertSame('https://voiceml.voicetel.com' . self::ROOT . '/my_cfg', (string) $this->request(1)->getUri());
        self::assertSame('', (string) $this->request(1)->getBody());
    }

    public function testListSendsCamelCasePageParamsAndDecodesContentMeta(): void
    {
        $page = [
            'content' => [self::resourceJson()],
            'meta' => [
                'direct_token' => true,
                'list_key' => 'content',
                'next_token' => 'tok-next',
                'page_size' => 1,
                'previous_token' => '',
            ],
        ];
        $client = $this->client([
            self::jsonResponse(200, $page),
            self::jsonResponse(200, $page),
        ]);
        $p = $client->voiceV2RecordingConfigurations->list(['pageSize' => 1, 'pageToken' => 'tok prev']);
        self::assertCount(1, $p->content);
        self::assertSame(self::ID, $p->content[0]->id);
        self::assertNotNull($p->meta);
        self::assertTrue($p->meta->directToken);
        self::assertSame('content', $p->meta->listKey);
        self::assertSame('tok-next', $p->meta->nextToken);
        self::assertSame(1, $p->meta->pageSize);

        $r0 = $this->request(0);
        self::assertSame('GET', $r0->getMethod());
        self::assertSame(self::ROOT, $r0->getUri()->getPath());
        self::assertSame('pageSize=1&pageToken=tok%20prev', $r0->getUri()->getQuery());

        $client->voiceV2RecordingConfigurations->list();
        self::assertSame('', $this->request(1)->getUri()->getQuery());
    }

    public function testListRejectsUnlistedQueryKeysViaRequestRules(): void
    {
        $client = $this->client([]);
        $this->expectException(ValidationException::class);
        $client->voiceV2RecordingConfigurations->list(['PageSize' => 5]);
    }

    public function testUpdatePutsBodyAndDeleteSendsBodylessDelete(): void
    {
        $client = $this->client([
            self::jsonResponse(200, self::resourceJson()),
            new Response(204, [], ''),
        ]);
        $client->voiceV2RecordingConfigurations->update(
            self::ID,
            new VoiceV2RecordingConfigurationRequest(configuration: ['configurationType' => 'Recording']),
        );
        $u = $this->request(0);
        self::assertSame('PUT', $u->getMethod());
        self::assertSame(self::ITEM, $u->getUri()->getPath());
        self::assertStringContainsString('application/json', $u->getHeaderLine('Content-Type'));
        self::assertSame(['configuration' => ['configurationType' => 'Recording']], json_decode((string) $u->getBody(), true, flags: JSON_THROW_ON_ERROR));

        $client->voiceV2RecordingConfigurations->delete(self::ID);
        $d = $this->request(1);
        self::assertSame('DELETE', $d->getMethod());
        self::assertSame(self::ITEM, $d->getUri()->getPath());
        self::assertSame('', (string) $d->getBody());
    }

    public function testUnknownIdUsesCanonical46004Error(): void
    {
        $client = $this->client([
            self::jsonResponse(404, [
                'code' => 46004,
                'message' => 'Recording: Configuration not found in account',
                'more_info' => 'https://www.twilio.com/docs/errors/46004',
                'status' => 404,
            ]),
        ]);
        $this->expectException(NotFoundException::class);
        try {
            $client->voiceV2RecordingConfigurations->fetch('voice_recordingconfiguration_missing');
        } catch (NotFoundException $e) {
            self::assertSame(404, $e->statusCode);
            self::assertSame(46004, $e->errorCode);
            throw $e;
        }
    }

    public function testVendoredFixtureDeclaresAllFiveRecordingConfigurationOperations(): void
    {
        $raw = (string) file_get_contents(__DIR__ . '/fixtures/voiceml-openapi.json');
        self::assertSame('2475aaa684b36d134e0a7fec817b881ef3a1d55ff48561fa0ebdf1d6db12624b', hash('sha256', $raw));
        self::assertStringNotContainsString('__VOICEML_BASE_URL__', $raw);
        $spec = json_decode($raw, true, flags: JSON_THROW_ON_ERROR);
        self::assertSame('0.9.22', Version::VERSION);
        self::assertSame('0.9.22', $spec['info']['version']);
        self::assertCount(205, $spec['paths']);

        $operations = 0;
        foreach ($spec['paths'] as $item) {
            foreach ($item as $operation) {
                if (is_array($operation) && isset($operation['operationId'])) {
                    ++$operations;
                }
            }
        }
        self::assertSame(364, $operations);

        $col = $spec['paths'][self::ROOT];
        self::assertSame('voice.v2.recordingConfigurations.list', $col['get']['operationId']);
        self::assertSame('voice.v2.recordingConfigurations.create', $col['post']['operationId']);
        self::assertSame('VoiceV2RecordingConfiguration', $col['get']['tags'][0]);
        self::assertSame(
            '#/components/schemas/VoiceV2RecordingConfigurationRequest',
            $col['post']['requestBody']['content']['application/json']['schema']['$ref'],
        );
        self::assertSame(
            ['pageSize', 'pageToken'],
            array_column($col['get']['parameters'], 'name'),
        );

        $item = $spec['paths'][self::ROOT . '/{IdOrUniqueName}'];
        self::assertSame('voice.v2.recordingConfigurations.fetch', $item['get']['operationId']);
        self::assertSame('voice.v2.recordingConfigurations.update', $item['put']['operationId']);
        self::assertSame('voice.v2.recordingConfigurations.delete', $item['delete']['operationId']);
        self::assertArrayNotHasKey('requestBody', $item['get']);
        self::assertArrayNotHasKey('requestBody', $item['delete']);
        self::assertArrayNotHasKey('content', $item['delete']['responses'][204]);
        self::assertSame('IdOrUniqueName', $item['parameters'][0]['name']);
    }
}
