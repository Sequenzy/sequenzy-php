<?php

namespace Sequenzy\Subscribers\Requests;

use Sequenzy\Core\Json\JsonSerializableType;

class ListLeadScoreChangesRequest extends JsonSerializableType
{
    /**
     * @var ?int $after Exclusive workspace cursor. Start at zero.
     */
    public ?int $after;

    /**
     * @param array{
     *   after?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->after = $values['after'] ?? null;
    }
}
