<?php

namespace Sequenzy\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;

class LeadScoringSettings extends JsonSerializableType
{
    /**
     * @var LeadScoringConfig $config
     */
    #[JsonProperty('config')]
    public LeadScoringConfig $config;

    /**
     * @var ?LeadScoringConfig $preset Unsaved suggestion on GET at revision zero only. Disabled with no actions. Copy into config and review before enabling.
     */
    #[JsonProperty('preset')]
    public ?LeadScoringConfig $preset;

    /**
     * @var bool $refreshing A workspace profile refresh is due or in progress.
     */
    #[JsonProperty('refreshing')]
    public bool $refreshing;

    /**
     * @var int $revision Zero before first save.
     */
    #[JsonProperty('revision')]
    public int $revision;

    /**
     * @var bool $stalled The refresh is over ten minutes overdue.
     */
    #[JsonProperty('stalled')]
    public bool $stalled;

    /**
     * @param array{
     *   config: LeadScoringConfig,
     *   refreshing: bool,
     *   revision: int,
     *   stalled: bool,
     *   preset?: ?LeadScoringConfig,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->config = $values['config'];
        $this->preset = $values['preset'] ?? null;
        $this->refreshing = $values['refreshing'];
        $this->revision = $values['revision'];
        $this->stalled = $values['stalled'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
