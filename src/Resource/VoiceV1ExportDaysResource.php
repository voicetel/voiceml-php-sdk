<?php

declare(strict_types=1);

namespace VoiceML\Resource;

use VoiceML\Model\VoiceV1ExportDayList;

/**
 * `/v1/Exports/Calls/Days` — list and fetch gzip JSON-lines Calls Day files
 * from Bulk Export.
 */
final class VoiceV1ExportDaysResource extends Resource
{
    public function list(): VoiceV1ExportDayList
    {
        /** @var array<string,mixed> $raw */
        $raw = $this->transport->request('GET', $this->v1Path('Exports', 'Calls', 'Days'));
        return VoiceV1ExportDayList::fromArray($raw);
    }

    /**
     * Fetch a Calls Day file, following its presigned redirect with the
     * transport's redirect-safety rules.
     *
     * @return array{status:int, body:string, headers:array<string,array<int,string>>}
     */
    public function fetch(string $day): array
    {
        return $this->transport->fetchBytes($this->v1Path('Exports', 'Calls', 'Days', $day), '*/*');
    }
}
