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
use VoiceML\Model\VoiceV1ExportDayList;
use VoiceML\Version;

/** Wire-shape coverage for request fields introduced in the previous canonical release. */
final class V0912Test extends TestCase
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

    public function testVersionAndFixtureAreCanonicalCurrent(): void
    {
        self::assertSame('0.9.16', Version::VERSION);
        $raw = (string) file_get_contents(__DIR__ . '/fixtures/voiceml-openapi.json');
        self::assertSame('83f186d65a77fd566070c725fceb89ac23855bd47ebb48d4918a760928cefd2e', hash('sha256', $raw));
        $spec = json_decode($raw, true, flags: JSON_THROW_ON_ERROR);
        self::assertSame('0.9.16', $spec['info']['version']);
        self::assertCount(201, $spec['paths']);
        self::assertArrayHasKey('/v1/Archives/{Date}/Calls/{Sid}', $spec['paths']);
        self::assertSame('voice.v1.archives.delete', $spec['paths']['/v1/Archives/{Date}/Calls/{Sid}']['delete']['operationId']);
        self::assertSame('voice.v1.exportDays.list', $spec['paths']['/v1/Exports/Calls/Days']['get']['operationId']);
        self::assertSame('voice.v1.exportDays.fetch', $spec['paths']['/v1/Exports/Calls/Days/{Day}']['get']['operationId']);
        self::assertArrayHasKey('VoiceV1ExportDay', $spec['components']['schemas']);
        self::assertArrayHasKey('VoiceV1ExportDayList', $spec['components']['schemas']);
        self::assertContains('VoiceV1ArchivedCall', array_column($spec['tags'], 'name'));
        self::assertContains('VoiceV1ExportDay', array_column($spec['tags'], 'name'));
        $groups = array_column($spec['x-tagGroups'], 'tags', 'name');
        self::assertSame(['VoiceV1ArchivedCall', 'VoiceV1ExportDay'], $groups['Voice v1 — Archived Calls']);
    }

    public function testDeleteArchivedCallUsesCanonicalDateAndSidPath(): void
    {
        $client = $this->client([new Response(204)]);
        $client->voiceV1->archivedCalls->delete('2026-12-21', self::CALL);

        $request = $this->request();
        self::assertSame('DELETE', $request->getMethod());
        self::assertSame('/v1/Archives/2026-12-21/Calls/' . self::CALL, $request->getUri()->getPath());
        self::assertSame('', (string) $request->getBody());
    }

    public function testListExportDaysDecodesCatalog(): void
    {
        $client = $this->client([
            new Response(200, ['Content-Type' => 'application/json'], (string) json_encode([
                'days' => [[
                    'create_date' => '2026-12-21T00:00:00Z',
                    'day' => '2026-12-21',
                    'friendly_name' => 'calls',
                    'redirect_to' => null,
                    'resource_type' => 'calls',
                    'size' => 123,
                ]],
                'meta' => ['next_page_url' => 'https://voiceml.voicetel.com/v1/Exports/Calls/Days?page=1'],
            ], JSON_THROW_ON_ERROR)),
        ]);

        $page = $client->voiceV1->exportDays->list();

        self::assertInstanceOf(VoiceV1ExportDayList::class, $page);
        self::assertSame('/v1/Exports/Calls/Days', $this->request()->getUri()->getPath());
        self::assertCount(1, $page->days);
        self::assertSame('2026-12-21', $page->days[0]->day);
        self::assertSame('calls', $page->days[0]->resourceType);
        self::assertSame(123, $page->days[0]->size);
        self::assertSame('https://voiceml.voicetel.com/v1/Exports/Calls/Days?page=1', $page->meta->nextPageUrl);
    }

    public function testFetchExportDayFollowsPresignedRedirect(): void
    {
        $client = $this->client([
            new Response(302, ['Location' => 'https://exports.example.test/day.gz']),
            new Response(200, ['Content-Type' => 'application/gzip'], "day\\n"),
        ]);

        $result = $client->voiceV1->exportDays->fetch('2026-12-21');

        self::assertSame(200, $result['status']);
        self::assertSame("day\\n", $result['body']);
        self::assertCount(2, $this->history);
        self::assertSame('/v1/Exports/Calls/Days/2026-12-21', $this->request(0)->getUri()->getPath());
        self::assertSame('https://exports.example.test/day.gz', (string) $this->request(1)->getUri());
        self::assertTrue($this->request(0)->hasHeader('Authorization'));
        self::assertFalse($this->request(1)->hasHeader('Authorization'));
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
