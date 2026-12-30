<?php

namespace Sequenzy\Subscribers\Requests;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Types\LeadScoringConfig;
use Sequenzy\Core\Json\JsonProperty;

class UpdateLeadScoringRequest extends JsonSerializableType
{
    /**
     * @var LeadScoringConfig $config
     */
    #[JsonProperty('config')]
    public LeadScoringConfig $config;

    /**
     * @var int $revision
     */
    #[JsonProperty('revision')]
    public int $revision;

    /**
     * @param array{
     *   config: LeadScoringConfig,
     *   revision: int,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->config = $values['config'];
        $this->revision = $values['revision'];
    }
}
