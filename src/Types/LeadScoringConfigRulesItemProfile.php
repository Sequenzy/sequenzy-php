<?php

namespace Sequenzy\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;

class LeadScoringConfigRulesItemProfile extends JsonSerializableType
{
    /**
     * @var string $name email, emailDomain, firstName, lastName or a scalar custom attribute.
     */
    #[JsonProperty('name')]
    public string $name;

    /**
     * @var value-of<LeadScoringConfigRulesItemProfileOperator> $operator
     */
    #[JsonProperty('operator')]
    public string $operator;

    /**
     * @var int $points
     */
    #[JsonProperty('points')]
    public int $points;

    /**
     * @var string $value Empty for exists, numeric text for gte and lte, otherwise nonempty text.
     */
    #[JsonProperty('value')]
    public string $value;

    /**
     * @param array{
     *   name: string,
     *   operator: value-of<LeadScoringConfigRulesItemProfileOperator>,
     *   points: int,
     *   value: string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->name = $values['name'];
        $this->operator = $values['operator'];
        $this->points = $values['points'];
        $this->value = $values['value'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
