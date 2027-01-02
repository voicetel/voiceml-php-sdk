# Changelog

## [Unreleased]

### Changed

- Update the development test toolchain to PHPUnit 13.5 and PHPStan 2.4, and run
  CI on PHP 8.5. The SDK runtime requirement remains PHP 8.1 or later.

## [0.9.25] - 2027-01-02

This source-only update includes the canonical 0.9.25 API changes.

### Changed

- Made `ConversationsV1ServiceWebhookConfiguration.method` nullable in the response model and
  vendored schema, with the canonical `GET`, `POST` and `null` enum values; update request
  methods remain `GET` / `POST`.
- Synchronized the vendored public OpenAPI fixture with canonical 0.9.25
  (canonical JSON SHA-256 `39ff1d105e50da0d04ead719b9fb1c06e90fe6fb63c8c2287df3b3fff280881e`;
  canonical YAML SHA-256 `891d787202e4bfec363cc5353dc397c304063b9d56ad7afdcfd72d9721fc02b1`;
  vendored fixture SHA-256 `8bbf111270a6b96bef207a575af55cb628ae8202ba4e83ef6baa8f373e0970fc`),
  covering 207 paths and 366 operations. The `__VOICEML_BASE_URL__` placeholders are
  normalized to `https://voiceml.voicetel.com` and non-ASCII characters use ASCII escaping.
  The two source-only provider operations (`meetingProvider.fetch` and `rtcTurnProvider.fetch`)
  and the existing SIP Domain `DomainName` source-only treatment remain unchanged; no runtime
  operations were added.

## [0.9.24] - 2027-01-01

This source-only update includes the canonical OpenAPI 0.9.24 Balance corrections.

### Changed

- Synchronized the vendored OpenAPI fixture byte-for-byte with canonical 0.9.24
  (JSON SHA-256 `1b13ef740d5339fbc88f347c3b9e45e3645651fa9f03b093f019736fdc95472d`;
  YAML SHA-256 `aef2d9858456381e726ab8d5f24386ab0671039efdc06a263770b272042bbe9b`),
  covering 207 paths and 366 operations. The canonical `__VOICEML_BASE_URL__`
  placeholders are retained.
- Updated the Balance operation and `balance`/`currency` field descriptions for
  live carrier billing with fallback stubs. No SDK runtime operations or schema
  types changed; `meetingProvider.fetch` and `rtcTurnProvider.fetch` remain
  source-only and are not exposed by the client.

## [0.9.22] - 2026-12-26

This source release includes the canonical 0.9.22 API changes.

### Added

- SIP Domain message-waiting counts on `$client->sip->domains`:
  `fetchMessageWaiting($domainSid, $username)`,
  `updateMessageWaiting($domainSid, $username, $body)` (typed
  `UpdateSipMessageWaitingRequest` or array with `NewMessages`/`OldMessages`,
  0-99999, at least one) and `deleteMessageWaiting($domainSid, $username)`,
  with the `SipMessageWaiting` response model, for
  `/2010-04-01/Accounts/{AccountSid}/SIP/Domains/{DomainSid}/MessageWaiting/{Username}.json`
  (`sip_message_waiting.*`).

### Changed

- Synchronized the vendored public OpenAPI fixture with canonical 0.9.22
  (canonical snapshot SHA-256 `3c3a1f2c93ff9c1ac8c3fd2fec95cdf1da0bf1ed0627dbb9bba347ac02886266`;
  vendored fixture SHA-256 `2475aaa684b36d134e0a7fec817b881ef3a1d55ff48561fa0ebdf1d6db12624b`),
  covering 205 paths and 364 operations.

## [0.9.21] - 2026-12-25

This source release includes the canonical 0.9.21 API changes.

### Added

- Voice v2 Recording Configurations CRUD on `$client->voiceV2RecordingConfigurations`:
  `create`, `fetch` (by id or unique name), `list` (`pageSize`/`pageToken` query and
  `content`/`meta` response envelope), `update` (full replace by id), and `delete`
  (bodyless 204) for `/v2/Configurations/Recording` and
  `/v2/Configurations/Recording/{IdOrUniqueName}` on the default host with JSON
  request bodies and no `.json` suffix.

### Changed

- Synchronized the vendored public OpenAPI fixture with canonical 0.9.21
  (canonical snapshot SHA-256 `08a01232fad6d3ee6d64f2e942b57b9b8e1de25ea8f6cac6e9dbee6640c07018`;
  vendored fixture SHA-256 `dc90b51a09f7e524ef03901327b356a29221bc6bad7427c14e0e2e88228a5c69`),
  covering 204 paths and 361 operations.

## [0.9.20] - 2026-12-24

This source release includes the canonical 0.9.20 API changes.

### Added

- SIP device provisioning activation codes can be revoked with
  `sip->credentialLists->deleteProvisionCode($credentialListSid, $credentialSid, $provisionCodeSid)`.
  The method calls `DELETE /SIP/CredentialLists/{CredentialListSid}/Credentials/{Sid}/ProvisionCodes/{ProvisionCodeSid}.json`
  without a request body and returns nothing after the canonical 204 response.
  Unknown, foreign, mismatched, and already-revoked grants use the canonical 404
  error behavior. Revocation does not rotate the SIP password or disconnect a
  phone that already redeemed the code.

### Changed

- Synchronized the vendored public OpenAPI fixture with canonical 0.9.20
  (canonical snapshot SHA-256 `7f67ea08224056f2c0c42935ed27a88c308690185a56cbe253c75d6408599dda`;
  vendored fixture SHA-256 `d1db8af1c775f0d4820dc42275024baf17533f60e616cb04aa92a5752fbf0260`),
  covering 202 paths and 356 operations.

## [0.9.19] - 2026-12-23

This release includes the canonical 0.9.19 API changes.

### Changed

- Service-scoped Bindings list now accepts repeatable `BindingType` and `Identity`
  query parameters, encoded as repeated form fields.
- Conversations error and 202 responses are documented more precisely.
- Synchronized the vendored public OpenAPI fixture with canonical 0.9.19
  (canonical snapshot SHA-256 `a6522c9861e87cfa445d066b4669bf15bcba15aa58a0580cdf0ec21740771406`;
  vendored fixture SHA-256 `c205ab88f6a5c0c87e91be1a92cfa1873145963c22f244277c674f076030ea00`),
  covering 201 paths and 355 operations.

## [0.9.18] - 2026-12-23

This release includes the canonical 0.9.18 API changes.

### Changed

- Messaging Service `inbound_request_url`, `fallback_url`, and `status_callback`
  are nullable until a request names them.
- Messaging Service responses now include `links` and
  `us_app_to_person_registered`.
- Synchronized the vendored public OpenAPI fixture with canonical 0.9.18
  (canonical snapshot SHA-256 `fc6d20a8236c8d7811d8d9248cab55c6265654582e135c7bdc02adbe6cd5a47c`;
  vendored fixture SHA-256 `ef341c7028efe37568ae24e171aec9a6c1df06e9ef29768dad10357c26084eb1`),
  covering 201 paths and 355 operations.

## [0.9.17] - 2026-12-22

Built against canonical OpenAPI 0.9.17 (201 paths, 355 operations).

### Changed

- Archive deletion (`DELETE /v1/Archives/{Date}/Calls/{Sid}`) is documented as
  asynchronous: a 204 acknowledges the deletion and the archive files are
  rewritten asynchronously. The operation also documents a 503 response when
  archive deletion is not configured on the deployment.
- `GET /v1/Exports/Calls/Days` documents a 404 response when the deployment has
  no exported-day store.

## [0.9.16] - 2026-12-22

Built against canonical OpenAPI 0.9.16 (201 paths, 355 operations; source
SHA-256 `7c12f4e936b6905174dfcddd998a8d61d9882e025eb0220715269d88f8e8eff1`).
This release includes the 0.9.14 and 0.9.15 additions below. The vendored
`tests/fixtures/voiceml-openapi.json` uses `https://voiceml.voicetel.com` in
both public-base-URL locations and has SHA-256
`83f186d65a77fd566070c725fceb89ac23855bd47ebb48d4918a760928cefd2e`.
Contract coverage remains at 55 operations accepting `Idempotency-Key`.

### Added
- Account- and service-scoped Conversation Webhook create/update requests now
  support `Configuration.Filters`, `Configuration.Triggers`, and integer
  `Configuration.ReplayAfter`, including `ReplayAfter` on updates. List values
  use repeated dotted form fields.
- Focused coverage for all 355 operations and all 201 paths.

### Changed
- Conversation Message Receipt `status` is nullable at both account and service
  scope and decodes JSON `null` without substituting an empty string.
- `ConversationsV1ConfigAddressList` decodes the required
  `address_configurations` response property as `addressConfigurations`.
- The SIP provisioning-code example is the valid `AB23-CDEF`; schema tests
  verify its pattern and nine-character minimum and maximum lengths.

## [0.9.15] - 2026-12-22

### Added
- Service-scoped User Conversations now support fetch, update, and delete via
  `services->scope($chatServiceSid)->users->conversations($userSid)`. The typed
  `UpdateConversationsV1ServiceUserConversationRequest` accepts optional
  `LastReadMessageIndex`, `LastReadTimestamp`, and `NotificationLevel`
  (`default` or `muted`) form fields. Responses reuse
  `ConversationsV1ServiceUserConversation` and the Conversations host.

## [0.9.14] - 2026-12-22

### Added
- Account- and service-scoped Conversation Messages expose
  `channelMetadata($messageSid)` for `GET .../ChannelMetadata`.
- `ConversationsV1ConversationMessageChannelMetadata` provides typed nullable
  SIDs, channel `type`, free-form `data`, and `url` response fields.

## [0.9.13] - 2026-12-22

Built against canonical OpenAPI 0.9.13 (198 paths, 350 operations; source
SHA-256 `ea1344b9994190cd4c3047341c7a217283b16978b6412d8f56030abd24395612`).
The vendored `tests/fixtures/voiceml-openapi.json` retains the SDK's
public-base-URL substitution and has SHA-256
`79b6c6271105f9f098c0a331694043863eadebcf0de548618be04c15b71aba82`.

### Added
- **SIP device provisioning codes**:
  `sip->credentialLists->createProvisionCode($credentialListSid, $credentialSid, $domain)`
  calls `POST /SIP/CredentialLists/{CredentialListSid}/Credentials/{Sid}/ProvisionCodes.json`.
  The required `Domain` accepts a bare label or a full `<label>.vml.voice.tel`
  name. The 201 response decodes to `SipProvisionCode` (`sid`, `code`, and
  RFC3339 `expiresAt`); the single-use code is valid for 30 days. The optional
  `Idempotency-Key` uses `Client::withIdempotencyKey()`.
- `CreateSipProvisionCodeRequest` for typed request construction. This is a
  VoiceML extension, with contract coverage for all 350 operations.

## [0.9.12] - 2026-12-21

Built against the final canonical OpenAPI 0.9.12 document (source SHA-256
`3cb336e0cd924800f115af7d96371df3162a150b580ff4475e35befb3206d139`).
The vendored `tests/fixtures/voiceml-openapi.json` retains the SDK's
public-base-URL substitution and has SHA-256
`d299809f96895bc2a831743a2c59c25be10fb8401fc56da37ed0ef303f539117`.

### Added
- **Archived Calls**: `voiceV1->archivedCalls->delete($date, $sid)` for
  `DELETE /v1/Archives/{Date}/Calls/{Sid}`. Deletion affects only the Bulk
  Export archive, not the live Voice API call record; repeated deletion is
  idempotent.
- **Calls Day exports**: `voiceV1->exportDays->list()` and
  `voiceV1->exportDays->fetch($day)` for the `/v1/Exports/Calls/Days` list and
  redirecting Day-file fetch, with `VoiceV1ExportDay` and
  `VoiceV1ExportDayList` models.
- **`VoiceV1ArchivedCall` and `VoiceV1ExportDay` OpenAPI tags/group** and
  contract coverage for all 349 operations.

## [0.9.11] - 2026-12-21

Built against the canonical OpenAPI 0.9.11 document (vendored as
`tests/fixtures/voiceml-openapi.json`, SHA-256
`0798892b7ac90024f68c43adc7adc6c8dd978e2b44e5ef2cd51d76491e1dc3c0`), including
the 0.9.10 Message Feedback contract update.

### Added
- **`TimeLimit` on call update**: `UpdateCallRequest` gains `$timeLimit` for
  `POST /Calls/{sid}`.
- **`Byoc` on participant create**: `CreateParticipantRequest` gains `$byoc`
  for `POST /Conferences/{sid}/Participants`.

### Changed
- **Message Feedback**: `CreateMessageFeedbackRequest` already requires
  `$outcome`; documentation now matches 0.9.11. Success is 200, while missing
  or invalid outcomes or an unknown message return 400 errors.

## [0.9.9] - 2026-12-20

Built against the canonical OpenAPI 0.9.9 document (vendored byte-for-byte as
`tests/fixtures/voiceml-openapi.json`, SHA-256
`9bb881e1ea2be3422c117631a3de4b2c604648d7d3f8ac057feecd1c15e616c7`). The only
SDK-visible delta from 0.9.8 is a new request field on the REST recording-create
endpoint.

### Added
- **`Trim` on recording create**: `StartRecordingRequest` gains `$trim` for
  `POST /Calls/{sid}/Recordings`. The canonical default is `do-not-trim`;
  `trim-silence` trims leading and trailing silence from the finished recording
  (unlike the `<Record>` TwiML verb, whose default is `trim-silence`). The field
  is an open string: any other value trims nothing, as live Twilio accepts every
  spelling.

## [0.9.8] - 2026-12-20

Built against the canonical OpenAPI 0.9.8 document (vendored byte-for-byte as
`tests/fixtures/voiceml-openapi.json`, SHA-256
`fb28d1cd363954d85cfb46583a750806ecd475acfcad58f484e4f41aba2e9e1f`). It
includes the 0.9.6 and 0.9.7 fixture syncs, which were never published.

### Breaking changes
- **Nullable response fields**: every response property the API declares as
  nullable is now a nullable PHP property that decodes `null` (or an absent
  field) to `null`, instead of `''`, `false` or `'0'`. This touches 175
  fields across 30 models, mostly `sid`, `account_sid`, `date_created`,
  `date_updated`, `uri` and similar identifiers (for example `Call::$sid`
  is now `?string`).
- **Pricing**: `PricingPhoneNumberCountry::$phoneNumberPrices` is
  `?array` and `null` for an IsoCountry with no pricing data, which the
  server answers with an all-null 200 body (#721).
- **SIP registrations**: `SipRegistration::$contacts` is a list of the new
  `SipRegistrationContact` model (`contact`, `registered`, `expiresAt`,
  `received`, `socket`, `userAgent`). The objects the API returns were
  previously cast to strings.

### Added
- **Idempotency-Key**: `Client::withIdempotencyKey($key)` returns a client
  that sends the optional `Idempotency-Key` header on every POST; the
  `idempotencyKey:` constructor argument and `Transport::withIdempotencyKey()`
  do the same. An empty key raises `ConfigurationException`.
- **Conferences**: `conferences->update()` with the new
  `UpdateConferenceRequest` (`status`, `announceUrl`, `announceMethod`);
  `Status` is no longer required. `end()` still sends `Status=completed`.
- **Participants**: `CreateParticipantRequest` gains `waitUrl`,
  `waitMethod`, `beep`, `maxParticipants`, `record`, `trim`,
  `recordingChannels`, `recordingTrack`, `recordingStatusCallback(Method)`,
  `conferenceRecord`, `conferenceTrim`,
  `conferenceRecordingStatusCallback(Method|Event)`, the `machineDetection*`
  settings and `amdStatusCallback(Method)`. `UpdateParticipantRequest` gains
  `announceUrl`, `announceMethod`, `holdUrl`, `holdMethod`, `beepOnExit` and
  `endConferenceOnExit`.
- **IncomingPhoneNumbers**: `CreateTypedIncomingPhoneNumberRequest`
  (Local, Mobile, TollFree) carries the full body: voice fallback, SMS URLs
  and fallback, `smsApplicationSid`, `voiceApplicationSid`, `statusCallback`
  and `statusCallbackMethod`. `voiceCallerIdLookup` on every create and on
  update (#685).
- **Accounts**: `retentionBackupEnabled` on `UpdateAccountRequest`
  (VoiceML extension).
- **Messaging Services**: `advancedOptOut` on `CreateMessagingServiceRequest`
  and `UpdateMessagingServiceRequest` (VoiceML extension).
- **Applications**: `Application::$publicApplicationConnectEnabled`.
- **Recordings**: `recordings->getAudio($sid, requestedChannels: 1|2)`.
- **Pagination**: `Page` and `PageToken` are accepted on the v1/v2 lists that
  declare them (Monitor Alerts, Voice v1 BYOC trunks, connection policies and
  targets, IP records, source IP mappings, the Conversations lists, and the
  Pricing v1/v2 country lists). Monitor Alerts also accepts its `LogLevel`,
  `StartDate` and `EndDate` filters, which were refused before. The accepted
  query parameters for `/v1`, `/v2` and SIP lists now come from a table that a
  test regenerates from the fixture.

### Changed
- **Queues**: `maxSize` documentation follows the API: 1 to 5000, omitted on
  create = 1000.
- **CI** runs the full suite with the vendored 229-response conformance corpus
  and fails on any warning, deprecation, notice or skip.

## [0.9.5] - 2026-10-21

### Added
- **Calls**: `timeLimit` on `CreateCallRequest` — max call duration in
  seconds (explicit `0` or values above `14400` are rejected; a negative
  value disables the limit) (#296).
- **Conferences**: `conferenceStatusCallback`, `conferenceStatusCallbackMethod`
  and `conferenceStatusCallbackEvent` on `CreateParticipantRequest` —
  conference lifecycle webhooks for the participant (#296).
- **Conference recordings**: `pauseBehavior` on
  `UpdateConferenceRecordingRequest`, mirroring the call-scoped recording
  update (`skip` leaves the paused span out; `silence` keeps it) (#296).
- **Applications**: `smsUrl`, `smsMethod`, `smsFallbackUrl`,
  `smsFallbackMethod` and `publicApplicationConnectEnabled` on
  `CreateApplicationRequest` and `UpdateApplicationRequest` (#296).
- **Messages**: `sendAt` (RFC 3339 UTC date-time string) and `scheduleType`
  (`fixed`) on `CreateMessageRequest` for scheduled sending via a Messaging
  Service (#296).
- **Transcriptions**: `speechModel`, `enableAutomaticPunctuation` and
  `intelligenceService` on `StartTranscriptionRequest` (#296).

### Changed
- **Transcriptions**: `StartTranscriptionRequest::$statusCallback` renamed
  to `$statusCallbackUrl` (wire field `StatusCallback` → `StatusCallbackUrl`,
  the API's REST name for this route; the old wire name was never read by
  the server) (#296).

## [0.9.4] - 2026-10-21

### Added
- **IncomingPhoneNumbers**: `voiceApplicationSid`, `statusCallback` and
  `statusCallbackMethod` on `CreateIncomingPhoneNumberRequest` and
  `UpdateIncomingPhoneNumberRequest` — bind a voice application and
  receive inbound status callbacks (#296).
- **OutgoingCallerIds**: `callDelay`, `extension`, `statusCallback` and
  `statusCallbackMethod` on `CreateOutgoingCallerIdRequest` —
  verification-call parameters (#296).

## [0.9.3] - 2026-10-18

### Breaking changes
- **Removed methods** for endpoints the API no longer serves (405 / error
  20004): `calls->listStreams/getStream/listSiprec/getSiprec/listTranscriptions/getTranscription`
  and their `StreamList` / `SiprecList` models. The start/stop POSTs remain.
- **Pagination**: iterators follow `next_page_uri` / `meta.next_page_url`
  verbatim (with the PageToken) instead of synthesising `Page=N`.
  Page-counting loops never terminated for Calls and Conferences, and
  Messages/Recordings rejected `Page>0` without a token. `total` and
  `num_pages` were removed from list envelopes.
- **Retry policy**: non-idempotent POSTs are no longer retried on 5xx or
  timeouts (duplicate calls/messages prevention); they retry only on 429
  and connection-establishment failures.
- **List parameters typed**: `calls->list()`, the iterate helpers and the
  Conversations/Assistants/Voice/Pricing lists take typed parameter
  objects / typed arrays instead of loose named arguments; non-spec
  `StartTime>=` / `StartTime<=` filters are removed (use `startTime` /
  `startTimeLt` / `startTimeGt`).
- **IncomingPhoneNumbers**: create/update no longer send `FriendlyName`;
  the Local/Mobile/TollFree creates send only `PhoneNumber` /
  `VoiceUrl` / `VoiceMethod`; `capabilities` is nullable and absent
  flags decode as `false` instead of throwing.
- **Exceptions**: network failures raise `ConnectionException`
  (a `VoiceMLException`); 2xx decode failures say "could not decode"
  and keep the cause.

### Added
- **Form encoding fix (critical)**: list-valued parameters are sent as
  repeated keys (`StatusCallbackEvent=a&StatusCallbackEvent=b`), not
  `Key[0]=…`, which the server silently dropped — status-callback event
  masks on `POST /Calls`, role `Permission`, conversation `Participant`
  and webhook `Filters` now reach the server.
- 36 previously missing operations: Accounts fetch/update + **key
  rotation** (`rotateKey()`), Balance, OutgoingCallerIds, Message Media,
  Exports, account and recording Transcriptions, conference recording
  start, Usage Records (+8 windows), SIP Registrations, Messaging
  Service sender phone numbers, and openapi.yaml/yml diagnostics.
- **Monitor alerts** (`monitorAlerts`): `list()` / `fetch()` / `nextPage()`
  / `iterate()` for `GET /v1/Alerts`.
- **Message feedback** (`messages->createFeedback()`).
- `RequestValidator` for `X-Twilio-Signature` webhook verification.
- MMS (`mediaUrl`), `ValidityPeriod`, `StatusCallbackMethod` on message
  create; the `Sms*` webhook fields + `SmsApplicationSid` on
  IncomingPhoneNumbers; Application SMS callbacks; `RecordingTrack` /
  `PauseBehavior`; SIP list `FriendlyName` filters; typed `Notification`
  and `CallEvent` models.
- Spec-driven contract test (333/333 operations) against the vendored
  public spec; `phpstan` (level 5) in CI with zero findings; PHPUnit +
  phpstan matrices across PHP 8.1–8.4 and Guzzle 7/8.

### Fixed
- Path segments percent-encoded (`+` as `%2B`); `?`/`#`/`../` can no
  longer rewrite the request URL.
- Recording-audio and export downloads follow redirects manually,
  dropping Authorization on host changes and refusing https→http.
- `Retry-After` honoured as seconds or HTTP-date, capped at 60 s;
  the rate-limit exception exposes the parsed delay.
- Timeouts apply even with an injected HTTP client; `allow_redirects`
  is handled by the SDK.
- API key excluded from `var_dump`/`print_r` via `__debugInfo` and
  `#[\SensitiveParameter]`; Guzzle 8 exception hierarchy handled
  (`RequestException::getResponse()` no longer assumed).
- Diagnostics reuse the client's HTTP client and timeout and work
  without credentials; 503 maps to `ServerException`.
- `.gitattributes` export-ignore (tests/CI no longer shipped in dist);
  the hard-coded `version` field is removed from composer.json;
  homepage points at the API docs.

### Security
- Retry defaults no longer replay non-idempotent requests after
  timeouts or 5xx responses.

### Docs
- Fictional `555-0100`-range example numbers throughout; SECURITY.md
  supported-versions table updated to 0.9.x.
