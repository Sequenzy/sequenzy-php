<?php

namespace Sequenzy\Sequences\Requests;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;

class ApplyDraftSequencesRequest extends JsonSerializableType
{
    /**
     * @var ?bool $confirmLiveChange
     */
    #[JsonProperty('confirmLiveChange')]
    public ?bool $confirmLiveChange;

    /**
     * @var ?bool $dryRun
     */
    #[JsonProperty('dryRun')]
    public ?bool $dryRun;

    /**
     * @var ?bool $overwriteConflicts
     */
    #[JsonProperty('overwriteConflicts')]
    public ?bool $overwriteConflicts;

    /**
     * @param array{
     *   confirmLiveChange?: ?bool,
     *   dryRun?: ?bool,
     *   overwriteConflicts?: ?bool,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->confirmLiveChange = $values['confirmLiveChange'] ?? null;
        $this->dryRun = $values['dryRun'] ?? null;
        $this->overwriteConflicts = $values['overwriteConflicts'] ?? null;
    }
}
