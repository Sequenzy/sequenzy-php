<?php

namespace Sequenzy\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;

class LeadScoringConfigRulesItemEngagement extends JsonSerializableType
{
    /**
     * @var value-of<LeadScoringConfigRulesItemEngagementName> $name
     */
    #[JsonProperty('name')]
    public string $name;

    /**
     * @var int $points
     */
    #[JsonProperty('points')]
    public int $points;

    /**
     * @param array{
     *   name: value-of<LeadScoringConfigRulesItemEngagementName>,
     *   points: int,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->name = $values['name'];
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
