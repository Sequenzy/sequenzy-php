<?php

namespace Sequenzy\Sequences\Requests;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;

class RestoreVersionSequencesRequest extends JsonSerializableType
{
    /**
     * @var ?bool $asDraft
     */
    #[JsonProperty('asDraft')]
    public ?bool $asDraft;

    /**
     * @var ?bool $confirmLiveChange
     */
    #[JsonProperty('confirmLiveChange')]
    public ?bool $confirmLiveChange;

    /**
     * @param array{
     *   asDraft?: ?bool,
     *   confirmLiveChange?: ?bool,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->asDraft = $values['asDraft'] ?? null;
        $this->confirmLiveChange = $values['confirmLiveChange'] ?? null;
    }
}
