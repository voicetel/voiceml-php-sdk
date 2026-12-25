<?php

declare(strict_types=1);

namespace VoiceML\Resource;

use VoiceML\Model\VoiceV2RecordingConfiguration;
use VoiceML\Model\VoiceV2RecordingConfigurationList;
use VoiceML\Model\VoiceV2RecordingConfigurationRequest;

/**
 * `/v2/Configurations/Recording` — Voice v2 Recording Configurations CRUD on the
 * default host. JSON request bodies (no `.json` suffix); updates and deletes
 * require the configuration id (unique names are refused by the API).
 */
final class VoiceV2RecordingConfigurationsResource extends Resource
{
    /** @param array<string,mixed>|VoiceV2RecordingConfigurationRequest $body */
    public function create(array|VoiceV2RecordingConfigurationRequest $body): VoiceV2RecordingConfiguration
    {
        $json = $body instanceof VoiceV2RecordingConfigurationRequest ? $body->toArray() : $body;
        /** @var array<string,mixed> $raw */
        $raw = $this->transport->request('POST', $this->v2Path('Configurations', 'Recording'), null, null, $json);
        return VoiceV2RecordingConfiguration::fromArray($raw);
    }

    public function fetch(string $idOrUniqueName): VoiceV2RecordingConfiguration
    {
        /** @var array<string,mixed> $raw */
        $raw = $this->transport->request('GET', $this->v2Path('Configurations', 'Recording', $idOrUniqueName));
        return VoiceV2RecordingConfiguration::fromArray($raw);
    }

    /** @param array{pageSize?: int, pageToken?: string} $query */
    public function list(array $query = []): VoiceV2RecordingConfigurationList
    {
        /** @var array<string,mixed> $raw */
        $raw = $this->transport->request('GET', $this->v2Path('Configurations', 'Recording'), $query);
        return VoiceV2RecordingConfigurationList::fromArray($raw);
    }

    /** @param array<string,mixed>|VoiceV2RecordingConfigurationRequest $body */
    public function update(string $idOrUniqueName, array|VoiceV2RecordingConfigurationRequest $body): VoiceV2RecordingConfiguration
    {
        $json = $body instanceof VoiceV2RecordingConfigurationRequest ? $body->toArray() : $body;
        /** @var array<string,mixed> $raw */
        $raw = $this->transport->request('PUT', $this->v2Path('Configurations', 'Recording', $idOrUniqueName), null, null, $json);
        return VoiceV2RecordingConfiguration::fromArray($raw);
    }

    public function delete(string $idOrUniqueName): void
    {
        $this->transport->request('DELETE', $this->v2Path('Configurations', 'Recording', $idOrUniqueName));
    }
}
