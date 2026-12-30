<?php

namespace Sequenzy\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;

/**
 * Subtract points per complete idle period down to zero. Null disables decay.
 */
class LeadScoringConfigDecay extends JsonSerializableType
{
    /**
     * @var int $days
     */
    #[JsonProperty('days')]
    public int $days;

    /**
     * @var int $points
     */
    #[JsonProperty('points')]
    public int $points;

    /**
     * @param array{
     *   days: int,
     *   points: int,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->days = $values['days'];
        $this->points = $values['points'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
