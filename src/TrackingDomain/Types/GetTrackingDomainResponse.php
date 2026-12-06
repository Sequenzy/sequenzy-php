<?php

namespace Sequenzy\TrackingDomain\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Core\Types\ArrayType;
use Sequenzy\Types\TrackingDomain;

class GetTrackingDomainResponse extends JsonSerializableType
{
    /**
     * @var ?bool $requireCustomTracking True when this workspace's sending policy requires a verified custom tracking domain and disallows fallback to shared tracking domains.
     */
    #[JsonProperty('requireCustomTracking')]
    public ?bool $requireCustomTracking;

    /**
     * @var ?string $sendingDomain Echoed when filtered to one sending domain.
     */
    #[JsonProperty('sendingDomain')]
    public ?string $sendingDomain;

    /**
     * @var ?array<GetTrackingDomainResponseSendingDomainsItem> $sendingDomains Resolved tracking domain for each custom sending domain in the workspace.
     */
    #[JsonProperty('sendingDomains'), ArrayType([GetTrackingDomainResponseSendingDomainsItem::class])]
    public ?array $sendingDomains;

    /**
     * @var ?bool $success
     */
    #[JsonProperty('success')]
    public ?bool $success;

    /**
     * @var ?TrackingDomain $trackingDomain
     */
    #[JsonProperty('trackingDomain')]
    public ?TrackingDomain $trackingDomain;

    /**
     * @var ?array<GetTrackingDomainResponseTrackingDomainsItem> $trackingDomains All active tracking domains configured in the workspace.
     */
    #[JsonProperty('trackingDomains'), ArrayType([GetTrackingDomainResponseTrackingDomainsItem::class])]
    public ?array $trackingDomains;

    /**
     * @param array{
     *   requireCustomTracking?: ?bool,
     *   sendingDomain?: ?string,
     *   sendingDomains?: ?array<GetTrackingDomainResponseSendingDomainsItem>,
     *   success?: ?bool,
     *   trackingDomain?: ?TrackingDomain,
     *   trackingDomains?: ?array<GetTrackingDomainResponseTrackingDomainsItem>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->requireCustomTracking = $values['requireCustomTracking'] ?? null;
        $this->sendingDomain = $values['sendingDomain'] ?? null;
        $this->sendingDomains = $values['sendingDomains'] ?? null;
        $this->success = $values['success'] ?? null;
        $this->trackingDomain = $values['trackingDomain'] ?? null;
        $this->trackingDomains = $values['trackingDomains'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
