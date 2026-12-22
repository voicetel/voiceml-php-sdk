<?php

declare(strict_types=1);

namespace VoiceML\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use VoiceML\Model\ListUsageRecordsParams;
use VoiceML\Model\UsageRecord;

final class UsageRecordTest extends TestCase
{
    public function testCanonicalCategorySchemasAreOpenStrings(): void
    {
        /** @var array<string,mixed> $spec */
        $spec = json_decode(
            (string) file_get_contents(__DIR__ . '/fixtures/voiceml-openapi.json'),
            true,
            flags: JSON_THROW_ON_ERROR,
        );

        self::assertSame('0.9.16', $spec['info']['version']);
        $recordCategory = $spec['components']['schemas']['UsageRecord']['properties']['category'];
        self::assertSame(['string', 'null'], $recordCategory['type']);
        self::assertArrayNotHasKey('enum', $recordCategory);

        $usagePaths = array_filter(
            $spec['paths'],
            static fn (string $path): bool => str_contains($path, '/Usage/Records'),
            ARRAY_FILTER_USE_KEY,
        );
        self::assertCount(9, $usagePaths);
        foreach ($usagePaths as $path => $item) {
            $categoryParams = array_values(array_filter(
                $item['get']['parameters'],
                static fn (array $parameter): bool => ($parameter['name'] ?? null) === 'Category',
            ));
            self::assertCount(1, $categoryParams, $path);
            self::assertSame('string', $categoryParams[0]['schema']['type'], $path);
            self::assertArrayNotHasKey('enum', $categoryParams[0]['schema'], $path);
        }
    }

    #[DataProvider('openCategories')]
    public function testUsageRecordPreservesOpenCategoryValues(?string $category): void
    {
        $record = UsageRecord::fromArray(['category' => $category]);

        self::assertSame($category, $record->category);
    }

    #[DataProvider('openCategories')]
    public function testListUsageRecordsParamsEmitsOpenCategoryValues(?string $category): void
    {
        $query = (new ListUsageRecordsParams(category: $category))->toQuery();

        self::assertArrayHasKey('Category', $query);
        self::assertSame($category, $query['Category']);
    }

    /** @return iterable<string,array{0:?string}> */
    public static function openCategories(): iterable
    {
        yield 'caller ID lookups' => ['calleridlookups'];
        yield 'SMS inbound short code' => ['sms-inbound-shortcode'];
        yield 'future open category' => ['future-category'];
        yield 'null category' => [null];
    }
}
