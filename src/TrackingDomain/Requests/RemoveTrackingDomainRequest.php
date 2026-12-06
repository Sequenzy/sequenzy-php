<?php

namespace Sequenzy\TrackingDomain\Requests;

use Sequenzy\Core\Json\JsonSerializableType;

class RemoveTrackingDomainRequest extends JsonSerializableType
{
    /**
     * @var ?string $domain Optional tracking domain hostname to remove directly.
     */
    public ?string $domain;

    /**
     * @var ?string $sendingDomain Optional configured sending domain hostname whose tracking domain should be removed.
     */
    public ?string $sendingDomain;

    /**
     * @param array{
     *   domain?: ?string,
     *   sendingDomain?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->domain = $values['domain'] ?? null;
        $this->sendingDomain = $values['sendingDomain'] ?? null;
    }
}
