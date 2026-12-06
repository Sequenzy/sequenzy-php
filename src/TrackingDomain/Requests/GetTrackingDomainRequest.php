<?php

namespace Sequenzy\TrackingDomain\Requests;

use Sequenzy\Core\Json\JsonSerializableType;

class GetTrackingDomainRequest extends JsonSerializableType
{
    /**
     * @var ?string $sendingDomain Optional configured sending domain hostname to inspect its resolved tracking domain.
     */
    public ?string $sendingDomain;

    /**
     * @param array{
     *   sendingDomain?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->sendingDomain = $values['sendingDomain'] ?? null;
    }
}
