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
use VoiceML\Model\CreateSipProvisionCodeRequest;
use VoiceML\Model\SipProvisionCode;
use VoiceML\Version;

/** Wire and fixture coverage for SIP device provisioning codes. */
final class V0913Test extends TestCase
{
    private const ACCOUNT_SID = 'AC00000000000000000000000000000001';
    private const CREDENTIAL_LIST_SID = 'CL22222222222222222222222222222222';
    private const CREDENTIAL_SID = 'CR33333333333333333333333333333333';
    private const PROVISION_CODE_SID = 'PG77777777777777777777777777777777';
    private const PATH = '/2010-04-01/Accounts/' . self::ACCOUNT_SID
        . '/SIP/CredentialLists/' . self::CREDENTIAL_LIST_SID
        . '/Credentials/' . self::CREDENTIAL_SID . '/ProvisionCodes.json';
    private const ITEM_PATH = '/2010-04-01/Accounts/' . self::ACCOUNT_SID
        . '/SIP/CredentialLists/' . self::CREDENTIAL_LIST_SID
        . '/Credentials/' . self::CREDENTIAL_SID . '/ProvisionCodes/'
        . self::PROVISION_CODE_SID . '.json';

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

    /** @return array<string,string> */
    private static function provisionCodeJson(): array
    {
        return [
            'sid' => self::PROVISION_CODE_SID,
            'code' => 'AB23-CDEF',
            'expires_at' => '2027-01-21T10:00:00Z',
        ];
    }

    public function testCreateProvisionCodeUsesCanonicalRequestAndDecodesResponse(): void
    {
        $client = $this->client([
            new Response(
                201,
                ['Content-Type' => 'application/json'],
                (string) json_encode(self::provisionCodeJson(), JSON_THROW_ON_ERROR),
            ),
        ])->withIdempotencyKey('mint-1');

        $code = $client->sip->credentialLists->createProvisionCode(
            self::CREDENTIAL_LIST_SID,
            self::CREDENTIAL_SID,
            'acme',
        );

        $request = $this->request();
        self::assertSame('POST', $request->getMethod());
        self::assertSame('https://voiceml.voicetel.com' . self::PATH, (string) $request->getUri());
        self::assertSame('Domain=acme', (string) $request->getBody());
        self::assertSame('mint-1', $request->getHeaderLine('Idempotency-Key'));
        self::assertInstanceOf(SipProvisionCode::class, $code);
        self::assertSame(self::PROVISION_CODE_SID, $code->sid);
        self::assertSame('AB23-CDEF', $code->code);
        self::assertSame('2027-01-21T10:00:00Z', $code->expiresAt);
    }

    public function testCreateProvisionCodeRequestAcceptsFullDomain(): void
    {
        $body = new CreateSipProvisionCodeRequest(domain: 'acme.vml.voice.tel');
        self::assertSame(['Domain' => 'acme.vml.voice.tel'], $body->toForm());

        $client = $this->client([
            new Response(
                201,
                ['Content-Type' => 'application/json'],
                (string) json_encode(self::provisionCodeJson(), JSON_THROW_ON_ERROR),
            ),
        ]);
        $client->sip->credentialLists->createProvisionCode(
            self::CREDENTIAL_LIST_SID,
            self::CREDENTIAL_SID,
            $body,
        );

        $request = $this->request();
        self::assertSame(self::PATH, $request->getUri()->getPath());
        self::assertSame('Domain=acme.vml.voice.tel', (string) $request->getBody());
        self::assertFalse($request->hasHeader('Idempotency-Key'));
    }

    public function testDeleteProvisionCodeUsesCanonicalDeleteWithoutBody(): void
    {
        $client = $this->client([new Response(204)])->withIdempotencyKey('revoke-1');

        $client->sip->credentialLists->deleteProvisionCode(
            self::CREDENTIAL_LIST_SID,
            self::CREDENTIAL_SID,
            self::PROVISION_CODE_SID,
        );

        $request = $this->request();
        self::assertSame('DELETE', $request->getMethod());
        self::assertSame('https://voiceml.voicetel.com' . self::ITEM_PATH, (string) $request->getUri());
        self::assertSame('', (string) $request->getBody());
        self::assertFalse($request->hasHeader('Idempotency-Key'));
    }

    public function testDeleteProvisionCodeDecodesCanonicalNotFound(): void
    {
        $message = 'The requested provisioning activation code was not found';
        $client = $this->client([
            new Response(
                404,
                ['Content-Type' => 'application/json'],
                (string) json_encode([
                    'code' => 20404,
                    'message' => $message,
                    'more_info' => 'https://www.twilio.com/docs/errors/20404',
                    'status' => 404,
                ], JSON_THROW_ON_ERROR),
            ),
        ]);

        try {
            $client->sip->credentialLists->deleteProvisionCode(
                self::CREDENTIAL_LIST_SID,
                self::CREDENTIAL_SID,
                self::PROVISION_CODE_SID,
            );
            self::fail('expected NotFoundException');
        } catch (NotFoundException $e) {
            self::assertSame(404, $e->statusCode);
            self::assertSame(20404, $e->errorCode);
            self::assertSame($message, $e->getMessage());
            self::assertSame('https://www.twilio.com/docs/errors/20404', $e->moreInfo);
        }

        self::assertSame(self::ITEM_PATH, $this->request()->getUri()->getPath());
    }

    public function testVendoredFixtureDeclaresProvisionCodeOperations(): void
    {
        $raw = (string) file_get_contents(__DIR__ . '/fixtures/voiceml-openapi.json');
        self::assertSame('d1db8af1c775f0d4820dc42275024baf17533f60e616cb04aa92a5752fbf0260', hash('sha256', $raw));
        $spec = json_decode($raw, true, flags: JSON_THROW_ON_ERROR);
        self::assertSame('0.9.20', Version::VERSION);
        self::assertSame('0.9.20', $spec['info']['version']);
        self::assertCount(202, $spec['paths']);

        $operations = 0;
        foreach ($spec['paths'] as $item) {
            foreach ($item as $operation) {
                if (is_array($operation) && isset($operation['operationId'])) {
                    ++$operations;
                }
            }
        }
        self::assertSame(356, $operations);

        $path = '/2010-04-01/Accounts/{AccountSid}/SIP/CredentialLists/{CredentialListSid}/Credentials/{Sid}/ProvisionCodes.json';
        $operation = $spec['paths'][$path]['post'];
        self::assertSame('sip_credentials.provision_codes.create', $operation['operationId']);
        self::assertTrue($operation['requestBody']['required']);
        $form = $operation['requestBody']['content']['application/x-www-form-urlencoded']['schema'];
        self::assertSame('string', $form['properties']['Domain']['type']);
        self::assertSame(
            '#/components/schemas/SipProvisionCode',
            $operation['responses']['201']['content']['application/json']['schema']['$ref'],
        );
        self::assertSame('#/components/parameters/IdempotencyKey', $operation['parameters'][0]['$ref']);

        $deletePath = '/2010-04-01/Accounts/{AccountSid}/SIP/CredentialLists/{CredentialListSid}/Credentials/{Sid}/ProvisionCodes/{ProvisionCodeSid}.json';
        $delete = $spec['paths'][$deletePath]['delete'];
        self::assertSame('sip_credentials.provision_codes.delete', $delete['operationId']);
        self::assertArrayNotHasKey('requestBody', $delete);
        self::assertSame([204, 401, 404, 429, 500, 503], array_keys($delete['responses']));
        self::assertSame('Provisioning activation code revoked.', $delete['responses'][204]['description']);
        self::assertArrayNotHasKey('content', $delete['responses'][204]);
        self::assertSame('#/components/responses/NotFound', $delete['responses'][404]['$ref']);
        self::assertSame(
            '#/components/schemas/Error',
            $delete['responses'][503]['content']['application/json']['schema']['$ref'],
        );
        self::assertSame([
            '#/components/parameters/AccountSid',
            '#/components/parameters/SipParentCredentialListSid',
            '#/components/parameters/SipCredentialSid',
            '#/components/parameters/SipProvisionCodeSid',
        ], array_column($spec['paths'][$deletePath]['parameters'], '$ref'));
        $sid = $spec['components']['parameters']['SipProvisionCodeSid'];
        self::assertSame('ProvisionCodeSid', $sid['name']);
        self::assertSame('path', $sid['in']);
        self::assertTrue($sid['required']);
        self::assertSame('^PG[0-9a-f]{32}$', $sid['schema']['pattern']);

        $schema = $spec['components']['schemas']['SipProvisionCode'];
        self::assertSame(['sid', 'code', 'expires_at'], $schema['required']);
        self::assertSame('^PG[0-9a-f]{32}$', $schema['properties']['sid']['pattern']);
        $code = $schema['properties']['code'];
        self::assertSame('AB23-CDEF', $code['example']);
        self::assertSame(9, $code['minLength']);
        self::assertSame(9, $code['maxLength']);
        self::assertSame('^[A-HJ-NP-Z2-9]{4}-[A-HJ-NP-Z2-9]{4}$', $code['pattern']);
        self::assertSame(1, preg_match('~' . $code['pattern'] . '~', $code['example']));
        self::assertSame('date-time', $schema['properties']['expires_at']['format']);
    }
}
