<?php

declare(strict_types=1);

namespace VoiceML\Resource;

use VoiceML\Model\ListPageParams;
use VoiceML\Model\VoiceV1DialingPermissionsHrsPrefixList;
use VoiceML\Transport;

/** High-risk special prefixes for one DialingPermissions country. */
final class VoiceV1DialingPermissionsHighRiskSpecialPrefixesResource extends Resource
{
    public function __construct(
        Transport $transport,
        private readonly string $isoCode,
    ) {
        parent::__construct($transport);
    }

    public function list(?ListPageParams $params = null): VoiceV1DialingPermissionsHrsPrefixList
    {
        $query = ($params ?? new ListPageParams())->toQuery();
        /** @var array<string,mixed> $raw */
        $raw = $this->transport->request(
            'GET',
            $this->v1Path('DialingPermissions', 'Countries', $this->isoCode, 'HighRiskSpecialPrefixes'),
            $query,
        );
        return VoiceV1DialingPermissionsHrsPrefixList::fromArray($raw);
    }
}
