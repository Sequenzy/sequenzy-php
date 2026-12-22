<?php

namespace Sequenzy\Websites\Requests;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;

class ConfigureSendingDomainTrackingRequest extends JsonSerializableType
{
    /**
     * @var ?string $replyTo Reply address for emails sent from this domain, or null to use the workspace default.
     */
    #[JsonProperty('replyTo')]
    public ?string $replyTo;

    /**
     * @var ?string $replyToName Display name of replyTo. Requires replyTo. Defaults to the part before the @. An address already saved as a reply profile keeps its saved name, and the response message says so.
     */
    #[JsonProperty('replyToName')]
    public ?string $replyToName;

    /**
     * @var ?string $trackingPrefix Tracking subdomain label, for example links. One DNS label of 1 to 63 letters, numbers or hyphens; inbound is reserved.
     */
    #[JsonProperty('trackingPrefix')]
    public ?string $trackingPrefix;

    /**
     * @param array{
     *   replyTo?: ?string,
     *   replyToName?: ?string,
     *   trackingPrefix?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->replyTo = $values['replyTo'] ?? null;
        $this->replyToName = $values['replyToName'] ?? null;
        $this->trackingPrefix = $values['trackingPrefix'] ?? null;
    }
}
