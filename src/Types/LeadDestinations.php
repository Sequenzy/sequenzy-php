<?php

namespace Sequenzy\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Core\Types\ArrayType;

class LeadDestinations extends JsonSerializableType
{
    /**
     * @var array<LeadDestination> $members
     */
    #[JsonProperty('members'), ArrayType([LeadDestination::class])]
    public array $members;

    /**
     * @var array<LeadDestination> $sequences
     */
    #[JsonProperty('sequences'), ArrayType([LeadDestination::class])]
    public array $sequences;

    /**
     * @param array{
     *   members: array<LeadDestination>,
     *   sequences: array<LeadDestination>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->members = $values['members'];
        $this->sequences = $values['sequences'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
