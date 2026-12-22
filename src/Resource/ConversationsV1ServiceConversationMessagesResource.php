<?php

declare(strict_types=1);

namespace VoiceML\Resource;

use VoiceML\Model\ConversationsV1ConversationMessageChannelMetadata;
use VoiceML\Model\ConversationsV1ServiceConversationMessage;
use VoiceML\Model\ConversationsV1ServiceConversationMessageList;
use VoiceML\Model\CreateConversationsV1ServiceConversationMessageRequest;
use VoiceML\Model\UpdateConversationsV1ServiceConversationMessageRequest;
use VoiceML\Transport;

/**
 * `/v1/Services/{ChatServiceSid}/Conversations/{ConversationSid}/Messages`.
 * Produced via {@see ConversationsV1ServiceConversationsResource::messages()}.
 */
final class ConversationsV1ServiceConversationMessagesResource extends Resource
{
    public function __construct(
        Transport $transport,
        private readonly string $chatServiceSid,
        private readonly string $conversationSid,
    ) {
        parent::__construct($transport);
    }

    /** @param array<string,mixed>|CreateConversationsV1ServiceConversationMessageRequest $body */
    public function create(array|CreateConversationsV1ServiceConversationMessageRequest $body = []): ConversationsV1ServiceConversationMessage
    {
        $form = $body instanceof CreateConversationsV1ServiceConversationMessageRequest ? $body->toArray() : $body;
        /** @var array<string,mixed> $raw */
        $raw = $this->transport->request('POST', $this->v1Path('Services', $this->chatServiceSid, 'Conversations', $this->conversationSid, 'Messages'), null, $form);
        return ConversationsV1ServiceConversationMessage::fromArray($raw);
    }

    /** @param array<string,mixed> $query */
    public function list(array $query = []): ConversationsV1ServiceConversationMessageList
    {
        /** @var array<string,mixed> $raw */
        $raw = $this->transport->request('GET', $this->v1Path('Services', $this->chatServiceSid, 'Conversations', $this->conversationSid, 'Messages'), $query);
        return ConversationsV1ServiceConversationMessageList::fromArray($raw);
    }

    public function fetch(string $sid): ConversationsV1ServiceConversationMessage
    {
        /** @var array<string,mixed> $raw */
        $raw = $this->transport->request('GET', $this->v1Path('Services', $this->chatServiceSid, 'Conversations', $this->conversationSid, 'Messages', $sid));
        return ConversationsV1ServiceConversationMessage::fromArray($raw);
    }

    /** @param array<string,mixed>|UpdateConversationsV1ServiceConversationMessageRequest $body */
    public function update(string $sid, array|UpdateConversationsV1ServiceConversationMessageRequest $body = []): ConversationsV1ServiceConversationMessage
    {
        $form = $body instanceof UpdateConversationsV1ServiceConversationMessageRequest ? $body->toArray() : $body;
        /** @var array<string,mixed> $raw */
        $raw = $this->transport->request('POST', $this->v1Path('Services', $this->chatServiceSid, 'Conversations', $this->conversationSid, 'Messages', $sid), null, $form);
        return ConversationsV1ServiceConversationMessage::fromArray($raw);
    }

    public function delete(string $sid): void
    {
        $this->transport->request('DELETE', $this->v1Path('Services', $this->chatServiceSid, 'Conversations', $this->conversationSid, 'Messages', $sid));
    }

    /** Fetch the channel-specific metadata attached to a message. */
    public function channelMetadata(string $messageSid): ConversationsV1ConversationMessageChannelMetadata
    {
        /** @var array<string,mixed> $raw */
        $raw = $this->transport->request(
            'GET',
            $this->v1Path('Services', $this->chatServiceSid, 'Conversations', $this->conversationSid, 'Messages', $messageSid, 'ChannelMetadata'),
        );
        return ConversationsV1ConversationMessageChannelMetadata::fromArray($raw);
    }

    /** Sub-collection: per-channel delivery receipts. */
    public function receipts(string $messageSid): ConversationsV1ServiceConversationMessageReceiptsResource
    {
        return new ConversationsV1ServiceConversationMessageReceiptsResource(
            $this->transport,
            $this->chatServiceSid,
            $this->conversationSid,
            $messageSid,
        );
    }
}
