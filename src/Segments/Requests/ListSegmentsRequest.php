<?php

namespace Sequenzy\Segments\Requests;

use Sequenzy\Core\Json\JsonSerializableType;

class ListSegmentsRequest extends JsonSerializableType
{
    /**
     * @var ?bool $includeCounts Set to true to compute live subscriberCount and activeSubscriberCount per segment within a bounded per-segment time budget. Defaults to false (cached counts or null).
     */
    public ?bool $includeCounts;

    /**
     * @param array{
     *   includeCounts?: ?bool,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->includeCounts = $values['includeCounts'] ?? null;
    }
}
