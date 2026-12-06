<?php

namespace Sequenzy\TrackingDomain\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Types\TrackingDomain;

class GetTrackingDomainResponseSendingDomainsItem extends JsonSerializableType
{
    /**
     * @var ?string $domain
     */
    #[JsonProperty('domain')]
    public ?string $domain;

    /**
     * @var ?TrackingDomain $trackingDomain
     */
    #[JsonProperty('trackingDomain')]
    public ?TrackingDomain $trackingDomain;

    /**
     * @param array{
     *   domain?: ?string,
     *   trackingDomain?: ?TrackingDomain,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->domain = $values['domain'] ?? null;
        $this->trackingDomain = $values['trackingDomain'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
