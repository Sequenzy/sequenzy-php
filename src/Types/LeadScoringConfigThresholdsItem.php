<?php

namespace Sequenzy\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;

class LeadScoringConfigThresholdsItem extends JsonSerializableType
{
    /**
     * @var string $name
     */
    #[JsonProperty('name')]
    public string $name;

    /**
     * @var ?string $notifyUserId Verified workspace member ID for a sales alert.
     */
    #[JsonProperty('notifyUserId')]
    public ?string $notifyUserId;

    /**
     * @var int $score
     */
    #[JsonProperty('score')]
    public int $score;

    /**
     * @var ?string $sequenceId Active manual sequence ID. Its steps can message contacts.
     */
    #[JsonProperty('sequenceId')]
    public ?string $sequenceId;

    /**
     * @param array{
     *   name: string,
     *   score: int,
     *   notifyUserId?: ?string,
     *   sequenceId?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->name = $values['name'];
        $this->notifyUserId = $values['notifyUserId'] ?? null;
        $this->score = $values['score'];
        $this->sequenceId = $values['sequenceId'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
