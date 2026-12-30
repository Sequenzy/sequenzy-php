<?php

namespace Sequenzy\Subscribers\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Types\LeadScoringSettings;
use Sequenzy\Core\Json\JsonProperty;

class UpdateLeadScoringResponse extends JsonSerializableType
{
    /**
     * @var LeadScoringSettings $data
     */
    #[JsonProperty('data')]
    public LeadScoringSettings $data;

    /**
     * @var bool $success
     */
    #[JsonProperty('success')]
    public bool $success;

    /**
     * @param array{
     *   data: LeadScoringSettings,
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
