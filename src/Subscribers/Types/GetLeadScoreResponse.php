<?php

namespace Sequenzy\Subscribers\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Types\LeadScore;
use Sequenzy\Core\Json\JsonProperty;

class GetLeadScoreResponse extends JsonSerializableType
{
    /**
     * @var LeadScore $data
     */
    #[JsonProperty('data')]
    public LeadScore $data;

    /**
     * @var bool $success
     */
    #[JsonProperty('success')]
    public bool $success;

    /**
     * @param array{
     *   data: LeadScore,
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
