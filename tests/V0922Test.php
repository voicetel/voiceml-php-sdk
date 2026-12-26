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
use VoiceML\Model\SipMessageWaiting;
use VoiceML\Model\UpdateSipMessageWaitingRequest;
use VoiceML\Version;

/** Wire and fixture coverage for SIP Domain MessageWaiting (OpenAPI 0.9.22). */
final class V0922Test extends TestCase
{
    private const ACCOUNT_SID = 'AC00000000000000000000000000000001';
    private const DOMAIN_SID = 'SD11111111111111111111111111111111';
    private const USERNAME = 'alice.1';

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

    private function request(int $index = 0): RequestInterface
    {
        $request = $this->history[$index]['request'] ?? null;
        self::assertInstanceOf(RequestInterface::class, $request);
        return $request;
    }

    /** @return array<string,mixed> */
    private static function resourceJson(string $username = self::USERNAME): array
    {
        return [
            'account_sid' => self::ACCOUNT_SID,
            'domain_sid' => self::DOMAIN_SID,
            'username' => $username,
            'new_messages' => 3,
            'old_messages' => 1,
            'messages_waiting' => true,
            'date_updated' => 'Sat, 26 Dec 2026 12:00:00 +0000',
            'uri' => '/2010-04-01/Accounts/' . self::ACCOUNT_SID . '/SIP/Domains/' . self::DOMAIN_SID
                . '/MessageWaiting/' . $username . '.json',
        ];
    }

    private static function jsonResponse(int $status, array $payload): Response
    {
        return new Response($status, ['Content-Type' => 'application/json'], (string) json_encode($payload, JSON_THROW_ON_ERROR));
    }

    private static function expectedPath(string $username = self::USERNAME): string
    {
        return '/2010-04-01/Accounts/' . self::ACCOUNT_SID . '/SIP/Domains/' . self::DOMAIN_SID
            . '/MessageWaiting/' . rawurlencode($username) . '.json';
    }

    public function testFetchReturnsCounts(): void
    {
        $client = $this->client([self::jsonResponse(200, self::resourceJson())]);
        $out = $client->sip->domains->fetchMessageWaiting(self::DOMAIN_SID, self::USERNAME);
        self::assertInstanceOf(SipMessageWaiting::class, $out);
        self::assertSame(self::USERNAME, $out->username);
        self::assertSame(3, $out->newMessages);
        self::assertSame(1, $out->oldMessages);
        self::assertTrue($out->messagesWaiting);
        $r = $this->request();
        self::assertSame('GET', $r->getMethod());
        self::assertSame(self::expectedPath(), $r->getUri()->getPath());
        self::assertSame('', $r->getUri()->getQuery());
    }

    public function testUpdateSendsFormFromTypedAndArrayBodies(): void
    {
        $client = $this->client([
            self::jsonResponse(201, self::resourceJson()),
            self::jsonResponse(200, self::resourceJson()),
        ]);
        $client->sip->domains->updateMessageWaiting(
            self::DOMAIN_SID,
            self::USERNAME,
            new UpdateSipMessageWaitingRequest(newMessages: 4, oldMessages: 2),
        );
        $r0 = $this->request(0);
        self::assertSame('POST', $r0->getMethod());
        self::assertSame(self::expectedPath(), $r0->getUri()->getPath());
        parse_str((string) $r0->getBody(), $form0);
        self::assertSame(['NewMessages' => '4', 'OldMessages' => '2'], $form0);

        $client->sip->domains->updateMessageWaiting(
            self::DOMAIN_SID,
            self::USERNAME,
            ['NewMessages' => 0],
        );
        parse_str((string) $this->request(1)->getBody(), $form1);
        self::assertSame(['NewMessages' => '0'], $form1);
    }

    public function testDeleteSendsBodylessDelete(): void
    {
        $client = $this->client([new Response(204, [], '')]);
        $client->sip->domains->deleteMessageWaiting(self::DOMAIN_SID, self::USERNAME);
        $r = $this->request();
        self::assertSame('DELETE', $r->getMethod());
        self::assertSame(self::expectedPath(), $r->getUri()->getPath());
        self::assertSame('', (string) $r->getBody());
    }

    public function testUsernameIsPercentEncoded(): void
    {
        $client = $this->client([self::jsonResponse(200, self::resourceJson('alice+1'))]);
        $out = $client->sip->domains->fetchMessageWaiting(self::DOMAIN_SID, 'alice+1');
        self::assertSame('alice+1', $out->username);
        self::assertSame(self::expectedPath('alice+1'), $this->request()->getUri()->getPath());
        self::assertStringContainsString('alice%2B1.json', $this->request()->getUri()->getPath());
    }

    public function testUnknownUserIsCanonical20404(): void
    {
        $client = $this->client([
            self::jsonResponse(404, [
                'code' => 20404,
                'message' => 'The requested resource was not found',
                'more_info' => 'https://www.twilio.com/docs/errors/20404',
                'status' => 404,
            ]),
        ]);
        $this->expectException(NotFoundException::class);
        try {
            $client->sip->domains->fetchMessageWaiting(self::DOMAIN_SID, self::USERNAME);
        } catch (NotFoundException $e) {
            self::assertSame(404, $e->statusCode);
            self::assertSame(20404, $e->errorCode);
            throw $e;
        }
    }

    public function testMessageWaitingFormRejectsUnknownFields(): void
    {
        $client = $this->client([]);
        $this->expectException(ValidationException::class);
        $client->sip->domains->updateMessageWaiting(
            self::DOMAIN_SID,
            self::USERNAME,
            ['Bogus' => 1],
        );
    }

    public function testVendoredFixtureDeclaresMessageWaitingOperations(): void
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

        $path = '/2010-04-01/Accounts/{AccountSid}/SIP/Domains/{DomainSid}/MessageWaiting/{Username}.json';
        $item = $spec['paths'][$path];
        self::assertSame('sip_message_waiting.fetch', $item['get']['operationId']);
        self::assertSame('sip_message_waiting.update', $item['post']['operationId']);
        self::assertSame('sip_message_waiting.delete', $item['delete']['operationId']);
        self::assertSame('#/components/schemas/SipMessageWaiting', $item['get']['responses']['200']['content']['application/json']['schema']['$ref']);
        self::assertSame(['NewMessages', 'OldMessages'], array_keys($item['post']['requestBody']['content']['application/x-www-form-urlencoded']['schema']['properties']));
        self::assertSame(['account_sid', 'domain_sid', 'username', 'new_messages', 'old_messages', 'messages_waiting', 'date_updated', 'uri'], $spec['components']['schemas']['SipMessageWaiting']['required']);
    }
}
