<?php

declare(strict_types=1);

namespace VoiceML\Resource;

use VoiceML\Model\CreateKeyRequest;
use VoiceML\Model\Key;
use VoiceML\Model\KeyList;
use VoiceML\Model\ListPageParams;
use VoiceML\Model\NewKey;
use VoiceML\Model\UpdateKeyRequest;

/** Account API Keys (`/2010-04-01/Accounts/{AccountSid}/Keys`). */
final class KeysResource extends Resource
{
    public function list(?ListPageParams $params = null): KeyList
    {
        $query = ($params ?? new ListPageParams())->toQuery();
        /** @var array<string,mixed> $raw */
        $raw = $this->transport->request('GET', $this->path('Keys'), $query);
        return KeyList::fromArray($raw);
    }

    /** @param array<string,mixed>|CreateKeyRequest $body */
    public function create(array|CreateKeyRequest $body = []): NewKey
    {
        $form = $body instanceof CreateKeyRequest ? $body->toForm() : $body;
        /** @var array<string,mixed> $raw */
        $raw = $this->transport->request('POST', $this->path('Keys'), null, $form);
        return NewKey::fromArray($raw);
    }

    public function fetch(string $sid): Key
    {
        /** @var array<string,mixed> $raw */
        $raw = $this->transport->request('GET', $this->path('Keys', $sid));
        return Key::fromArray($raw);
    }

    /** @param array<string,mixed>|UpdateKeyRequest $body */
    public function update(string $sid, array|UpdateKeyRequest $body = []): Key
    {
        $form = $body instanceof UpdateKeyRequest ? $body->toForm() : $body;
        /** @var array<string,mixed> $raw */
        $raw = $this->transport->request('POST', $this->path('Keys', $sid), null, $form);
        return Key::fromArray($raw);
    }

    public function delete(string $sid): void
    {
        $this->transport->request('DELETE', $this->path('Keys', $sid));
    }

    public function nextPage(KeyList $page): ?KeyList
    {
        if ($page->nextPageUri === null || $page->nextPageUri === '') {
            return null;
        }
        /** @var array<string,mixed> $raw */
        $raw = $this->transport->requestPageUri($page->nextPageUri);
        return KeyList::fromArray($raw);
    }
}
