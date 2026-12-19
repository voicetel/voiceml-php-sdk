<?php

declare(strict_types=1);

namespace VoiceML\Tests;

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;
use VoiceML\Client;
use VoiceML\Exception\ApiException;
use VoiceML\Model\Model;
use VoiceML\Resource\Resource;

final class PaginationTest extends TestCase
{
    private const ACCOUNT_SID = 'AC00000000000000000000000000000001';
    private const API_KEY = 'test-api-key';
    private const BASE = 'https://voiceml.example.test';
    private const MESSAGING_BASE = 'https://messaging.example.test:8443';
    private const CONVERSATIONS_BASE = 'https://conversations.example.test';

    /**
     * @param list<Response> $responses
     * @return array{client: Client, history: array<int,array<string,mixed>>}
     */
    private function makeClient(array $responses): array
    {
        $mock = new MockHandler($responses);
        $stack = HandlerStack::create($mock);
        $history = [];
        $stack->push(Middleware::history($history));
        $guzzle = new GuzzleClient(['handler' => $stack, 'http_errors' => false]);

        $client = new Client(
            accountSid: self::ACCOUNT_SID,
            apiKey: self::API_KEY,
            baseUrl: self::BASE,
            messagingBaseUrl: self::MESSAGING_BASE,
            conversationsBaseUrl: self::CONVERSATIONS_BASE,
            httpClient: $guzzle,
            maxRetries: 0,
        );

        return ['client' => $client, 'history' => &$history];
    }

    /** @param array<string,mixed> $body */
    private function jsonResponse(array $body): Response
    {
        return new Response(
            200,
            ['Content-Type' => 'application/json'],
            json_encode($body, JSON_THROW_ON_ERROR),
        );
    }

    /**
     * @return array<string,mixed>
     */
    private function meta(string $canonicalOrigin, string $path, string $key, int $page, ?string $next): array
    {
        return [
            'first_page_url' => $canonicalOrigin . $path . '?PageSize=1&Page=0',
            'next_page_url' => $next,
            'previous_page_url' => null,
            'url' => $canonicalOrigin . $path . '?PageSize=1&Page=' . $page,
            'page' => $page,
            'page_size' => 1,
            'key' => $key,
        ];
    }

    private function resource(Client $client, string $product): Resource
    {
        return match ($product) {
            'voice' => $client->voiceV1->connectionPolicies,
            'monitor' => $client->monitorAlerts,
            'pricing' => $client->pricing->v1->voice->countries,
            'messaging' => $client->messagingV1->services,
            'conversations' => $client->conversationsV1->services,
            default => throw new \LogicException('unknown test product'),
        };
    }

    /**
     * @return iterable<string,array<int,mixed>>
     */
    public static function canonicalProductPages(): iterable
    {
        $conversationSid = 'IS' . str_repeat('5', 32);
        $conversationToken = 'PT' . base64_encode(sprintf(
            '{"order":null,"token":"%s"}',
            base64_encode('{"key":"' . $conversationSid . '","index":true}'),
        ));

        yield 'voice' => array_values([
            'product' => 'voice',
            'path' => '/v1/ConnectionPolicies',
            'key' => 'connection_policies',
            'property' => 'connectionPolicies',
            'first' => ['sid' => 'NY' . str_repeat('1', 32)],
            'second' => ['sid' => 'NY' . str_repeat('2', 32)],
            'canonicalOrigin' => 'https://voice.twilio.com',
            'targetOrigin' => self::BASE,
            'token' => 'PANY' . str_repeat('1', 32),
        ]);
        yield 'monitor' => array_values([
            'product' => 'monitor',
            'path' => '/v1/Alerts',
            'key' => 'alerts',
            'property' => 'alerts',
            'first' => ['sid' => 'NO' . str_repeat('1', 32)],
            'second' => ['sid' => 'NO' . str_repeat('2', 32)],
            'canonicalOrigin' => 'https://monitor.twilio.com',
            'targetOrigin' => self::BASE,
            'token' => 'PANO' . str_repeat('1', 32),
        ]);
        yield 'pricing' => array_values([
            'product' => 'pricing',
            'path' => '/v1/Voice/Countries',
            'key' => 'countries',
            'property' => 'countries',
            'first' => ['country' => 'United States', 'iso_country' => 'US'],
            'second' => ['country' => 'Canada', 'iso_country' => 'CA'],
            'canonicalOrigin' => 'https://pricing.twilio.com',
            'targetOrigin' => self::BASE,
            'token' => 'DNUS',
        ]);
        yield 'messaging' => array_values([
            'product' => 'messaging',
            'path' => '/v1/Services',
            'key' => 'services',
            'property' => 'services',
            'first' => ['sid' => 'MG' . str_repeat('3', 32)],
            'second' => ['sid' => 'MG' . str_repeat('4', 32)],
            'canonicalOrigin' => 'https://messaging.twilio.com',
            'targetOrigin' => self::MESSAGING_BASE,
            'token' => 'PTMG' . str_repeat('3', 32),
        ]);
        yield 'conversations' => array_values([
            'product' => 'conversations',
            'path' => '/v1/Services',
            'key' => 'services',
            'property' => 'services',
            'first' => ['sid' => 'IS' . str_repeat('4', 32)],
            'second' => ['sid' => $conversationSid],
            'canonicalOrigin' => 'https://conversations.twilio.com',
            'targetOrigin' => self::CONVERSATIONS_BASE,
            'token' => $conversationToken,
        ]);
    }

    /**
     * @param array<string,mixed> $first
     * @param array<string,mixed> $second
     */
    #[DataProvider('canonicalProductPages')]
    public function testCanonicalContinuationWalksTwoPagesOnConfiguredProductOrigin(
        string $product,
        string $path,
        string $key,
        string $property,
        array $first,
        array $second,
        string $canonicalOrigin,
        string $targetOrigin,
        string $token,
    ): void {
        $query = 'PageSize=1&PageToken=' . rawurlencode($token) . '&Page=1';
        $canonicalNext = $canonicalOrigin . $path . '?' . $query;
        $bag = $this->makeClient([
            $this->jsonResponse([
                $key => [$first],
                'meta' => $this->meta($canonicalOrigin, $path, $key, 0, $canonicalNext),
            ]),
            $this->jsonResponse([
                $key => [$second],
                'meta' => $this->meta($canonicalOrigin, $path, $key, 1, null),
            ]),
        ]);
        $resource = $this->resource($bag['client'], $product);
        self::assertTrue(is_callable([$resource, 'list']));

        /** @var mixed $firstPage */
        $firstPage = call_user_func([$resource, 'list'], ['PageSize' => 1]);
        self::assertInstanceOf(Model::class, $firstPage);
        self::assertCount(1, $firstPage->{$property});
        $secondPage = $resource->fetchNextPage($firstPage);

        self::assertInstanceOf(Model::class, $secondPage);
        self::assertCount(1, $secondPage->{$property});
        self::assertNull($resource->fetchNextPage($secondPage));
        self::assertCount(2, $bag['history']);

        /** @var RequestInterface $firstRequest */
        $firstRequest = $bag['history'][0]['request'];
        /** @var RequestInterface $secondRequest */
        $secondRequest = $bag['history'][1]['request'];
        self::assertSame($targetOrigin . $path . '?PageSize=1', (string) $firstRequest->getUri());
        self::assertSame($targetOrigin . $path . '?' . $query, (string) $secondRequest->getUri());
    }

    /**
     * @return iterable<string,array{string}>
     */
    public static function untrustedPageLinks(): iterable
    {
        yield 'unknown host' => ['https://attacker.example.test/v1/Alerts?PageSize=1&Page=1'];
        yield 'canonical host suffix lookalike' => ['https://voice.twilio.com.attacker.example.test/v1/Alerts'];
        yield 'non-HTTPS canonical link' => ['http://voice.twilio.com/v1/ConnectionPolicies?Page=1'];
        yield 'non-default canonical port' => ['https://voice.twilio.com:444/v1/ConnectionPolicies?Page=1'];
        yield 'canonical link with userinfo' => ['https://user@voice.twilio.com/v1/ConnectionPolicies?Page=1'];
    }

    #[DataProvider('untrustedPageLinks')]
    public function testUntrustedContinuationIsRefusedBeforeAnyRequest(string $uri): void
    {
        $bag = $this->makeClient([]);

        try {
            $bag['client']->transport()->requestPageUri($uri);
            self::fail('expected the foreign continuation to be refused');
        } catch (ApiException $e) {
            self::assertSame(0, $e->statusCode);
            self::assertStringContainsString('refusing to follow a page link', $e->getMessage());
        }

        self::assertCount(0, $bag['history']);
    }
}
