<?php

declare(strict_types=1);

namespace VoiceML\Resource;

use VoiceML\Model\ConversationsV1ServiceUserConversation;
use VoiceML\Model\ConversationsV1ServiceUserConversationList;
use VoiceML\Model\UpdateConversationsV1ServiceUserConversationRequest;
use VoiceML\Transport;

/**
 * `/v1/Services/{ChatServiceSid}/Users/{UserSid}/Conversations`.
 * Produced via {@see ConversationsV1ServiceUsersResource::conversations()}.
 */
final class ConversationsV1ServiceUserConversationsResource extends Resource
{
    public function __construct(
        Transport $transport,
        private readonly string $chatServiceSid,
        private readonly string $userSid,
    ) {
        parent::__construct($transport);
    }

    /** @param array<string,mixed> $query */
    public function list(array $query = []): ConversationsV1ServiceUserConversationList
    {
        /** @var array<string,mixed> $raw */
        $raw = $this->transport->request(
            'GET',
            $this->v1Path('Services', $this->chatServiceSid, 'Users', $this->userSid, 'Conversations'),
            $query,
        );
        return ConversationsV1ServiceUserConversationList::fromArray($raw);
    }

    public function fetch(string $conversationSid): ConversationsV1ServiceUserConversation
    {
        /** @var array<string,mixed> $raw */
        $raw = $this->transport->request(
            'GET',
            $this->v1Path('Services', $this->chatServiceSid, 'Users', $this->userSid, 'Conversations', $conversationSid),
        );
        return ConversationsV1ServiceUserConversation::fromArray($raw);
    }

    /** @param array<string,mixed>|UpdateConversationsV1ServiceUserConversationRequest $body */
    public function update(
        string $conversationSid,
        array|UpdateConversationsV1ServiceUserConversationRequest $body = [],
    ): ConversationsV1ServiceUserConversation {
        $form = $body instanceof UpdateConversationsV1ServiceUserConversationRequest ? $body->toArray() : $body;
        /** @var array<string,mixed> $raw */
        $raw = $this->transport->request(
            'POST',
            $this->v1Path('Services', $this->chatServiceSid, 'Users', $this->userSid, 'Conversations', $conversationSid),
            null,
            $form,
        );
        return ConversationsV1ServiceUserConversation::fromArray($raw);
    }

    public function delete(string $conversationSid): void
    {
        $this->transport->request(
            'DELETE',
            $this->v1Path('Services', $this->chatServiceSid, 'Users', $this->userSid, 'Conversations', $conversationSid),
        );
    }
}
