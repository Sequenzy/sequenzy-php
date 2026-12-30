<?php

namespace Sequenzy\Subscribers\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Types\LeadScorePage;
use Sequenzy\Core\Json\JsonProperty;

class ListLeadScoreChangesResponse extends JsonSerializableType
{
    /**
     * @var LeadScorePage $data
     */
    #[JsonProperty('data')]
    public LeadScorePage $data;

    /**
     * @var bool $success
     */
    #[JsonProperty('success')]
    public bool $success;

    /**
     * @param array{
     *   data: LeadScorePage,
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
