<?php

declare(strict_types=1);

namespace VoiceML\Resource;

/**
 * `/v1/Archives/{Date}/Calls/{Sid}` — deletion of an archived call from Bulk
 * Export. This is distinct from deleting the live Voice API call record.
 */
final class VoiceV1ArchivedCallsResource extends Resource
{
    /**
     * Delete an archived call. Unknown calls and repeated deletion are
     * idempotent 204 responses; the transport returns no body for them.
     */
    public function delete(string $date, string $sid): void
    {
        $this->transport->request('DELETE', $this->v1Path('Archives', $date, 'Calls', $sid));
    }
}
