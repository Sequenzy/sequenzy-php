<?php

namespace Sequenzy\TrackingDomain\Requests;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;

class SetTrackingDomainRequest extends JsonSerializableType
{
    /**
     * @var ?string $domain Tracking hostname, a subdomain such as links.example.com. Required unless useShared is true with sendingDomain. A leading https:// and trailing path are ignored.
     */
    #[JsonProperty('domain')]
    public ?string $domain;

    /**
     * @var ?string $sendingDomain Optional configured sending domain hostname to override instead of the workspace default.
     */
    #[JsonProperty('sendingDomain')]
    public ?string $sendingDomain;

    /**
     * @var ?bool $useShared When true with sendingDomain, routes that sending domain's links through Sequenzy's shared tracking domain instead of a custom tracker.
     */
    #[JsonProperty('useShared')]
    public ?bool $useShared;

    /**
     * @param array{
     *   domain?: ?string,
     *   sendingDomain?: ?string,
     *   useShared?: ?bool,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->domain = $values['domain'] ?? null;
        $this->sendingDomain = $values['sendingDomain'] ?? null;
        $this->useShared = $values['useShared'] ?? null;
    }
}
