<?php

declare(strict_types=1);

namespace VoiceML\Tests;

use PHPUnit\Framework\TestCase;
use VoiceML\Model\ConversationsV1ServiceWebhookConfiguration;
use VoiceML\Version;

/** Canonical OpenAPI 0.9.25 nullable service webhook method. */
final class V0925Test extends TestCase
{
    public function testVendoredFixtureDeclaresNullableWebhookMethod(): void
    {
        $raw = (string) file_get_contents(__DIR__ . '/fixtures/voiceml-openapi.json');
        self::assertSame('8bbf111270a6b96bef207a575af55cb628ae8202ba4e83ef6baa8f373e0970fc', hash('sha256', $raw));
        self::assertStringNotContainsString('__VOICEML_BASE_URL__', $raw);
        self::assertSame(0, preg_match('/[^\x00-\x7F]/', $raw));

        /** @var array<string,mixed> $spec */
        $spec = json_decode($raw, true, flags: JSON_THROW_ON_ERROR);
        self::assertSame('0.9.25', Version::VERSION);
        self::assertSame('0.9.25', $spec['info']['version']);

        $method = $spec['components']['schemas']['ConversationsV1ServiceWebhookConfiguration']['properties']['method'];
        self::assertSame(['string', 'null'], $method['type']);
        self::assertSame(['GET', 'POST', null], $method['enum']);
    }

    public function testResponseModelPreservesNullableMethod(): void
    {
        $nullable = ConversationsV1ServiceWebhookConfiguration::fromArray(['method' => null]);
        self::assertNull($nullable->method);

        $known = ConversationsV1ServiceWebhookConfiguration::fromArray(['method' => 'POST']);
        self::assertSame('POST', $known->method);
    }
}
