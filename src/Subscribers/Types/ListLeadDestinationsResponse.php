<?php

namespace Sequenzy\Subscribers\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Types\LeadDestinations;
use Sequenzy\Core\Json\JsonProperty;

class ListLeadDestinationsResponse extends JsonSerializableType
{
    /**
     * @var LeadDestinations $data
     */
    #[JsonProperty('data')]
    public LeadDestinations $data;

    /**
     * @var bool $success
     */
    #[JsonProperty('success')]
    public bool $success;

    /**
     * @param array{
     *   data: LeadDestinations,
     *   success: bool,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->data = $values['data'];
        $this->success = $values['success'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
