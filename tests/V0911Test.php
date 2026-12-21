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
use VoiceML\Model\CreateMessageFeedbackRequest;
use VoiceML\Model\CreateParticipantRequest;
use VoiceML\Model\UpdateCallRequest;
use VoiceML\Version;

/** Wire-shape coverage for the canonical 0.9.11 request fields. */
final class V0911Test extends TestCase
{
    private const ACCOUNT_SID = 'AC00000000000000000000000000000001';
    private const CALL = 'CA00000000000000000000000000000003';
    private const CONF = 'CF00000000000000000000000000000002';
    private const MESSAGE = 'SM00000000000000000000000000000004';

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
    private function form(int $index = 0): array
    {
        parse_str((string) $this->request($index)->getBody(), $form);

        /** @var array<string,string> $form */
        return $form;
    }

    public function testVersionAndFixtureAreCanonical0911(): void
    {
        self::assertSame('0.9.11', Version::VERSION);
        $raw = (string) file_get_contents(__DIR__ . '/fixtures/voiceml-openapi.json');
        self::assertSame('0798892b7ac90024f68c43adc7adc6c8dd978e2b44e5ef2cd51d76491e1dc3c0', hash('sha256', $raw));
        self::assertSame('0.9.11', json_decode($raw, true, flags: JSON_THROW_ON_ERROR)['info']['version']);
    }

    public function testUpdateCallSendsTimeLimit(): void
    {
        $client = $this->client([
            new Response(200, ['Content-Type' => 'application/json'], '{"sid":"' . self::CALL . '","status":"in-progress"}'),
        ]);
        $client->calls->update(self::CALL, new UpdateCallRequest(timeLimit: 90));

        $request = $this->request();
        self::assertSame('POST', $request->getMethod());
        self::assertStringEndsWith('/Accounts/' . self::ACCOUNT_SID . '/Calls/' . self::CALL . '.json', (string) $request->getUri());
        self::assertSame('90', $this->form()['TimeLimit'] ?? null);
    }

    public function testCreateParticipantSendsByoc(): void
    {
        $client = $this->client([
            new Response(201, ['Content-Type' => 'application/json'], '{"call_sid":"' . self::CALL . '","conference_sid":"' . self::CONF . '","status":"queued"}'),
        ]);
        $client->conferences->createParticipant(self::CONF, new CreateParticipantRequest(
            from: '+12025550100',
            to: '+12025550101',
            byoc: 'BY0123456789abcdef0123456789abcdef',
        ));

        $request = $this->request();
        self::assertStringEndsWith('/Conferences/' . self::CONF . '/Participants.json', (string) $request->getUri());
        $form = $this->form();
        self::assertSame('+12025550100', $form['From'] ?? null);
        self::assertSame('+12025550101', $form['To'] ?? null);
        self::assertSame('BY0123456789abcdef0123456789abcdef', $form['Byoc'] ?? null);
    }

    public function testMessageFeedbackRequiresAndSendsOutcome(): void
    {
        $client = $this->client([
            new Response(200, ['Content-Type' => 'application/json'], json_encode([
                'account_sid' => self::ACCOUNT_SID,
                'message_sid' => self::MESSAGE,
                'outcome' => 'unconfirmed',
                'date_created' => 'Mon, 17 Oct 2026 12:00:00 +0000',
                'date_updated' => 'Mon, 17 Oct 2026 12:00:00 +0000',
                'uri' => '/2010-04-01/Accounts/' . self::ACCOUNT_SID . '/Messages/' . self::MESSAGE . '/Feedback.json',
            ], JSON_THROW_ON_ERROR)),
        ]);
        $feedback = $client->messages->createFeedback(
            self::MESSAGE,
            new CreateMessageFeedbackRequest(outcome: 'unconfirmed'),
        );

        self::assertSame('/2010-04-01/Accounts/' . self::ACCOUNT_SID . '/Messages/' . self::MESSAGE . '/Feedback.json', parse_url((string) $this->request()->getUri(), PHP_URL_PATH));
        self::assertSame('Outcome=unconfirmed', (string) $this->request()->getBody());
        self::assertSame('unconfirmed', $feedback->outcome);
    }
}
