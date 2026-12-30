<?php

namespace Sequenzy\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Core\Types\ArrayType;

class LeadScoringConfig extends JsonSerializableType
{
    /**
     * @var ?LeadScoringConfigDecay $decay Subtract points per complete idle period down to zero. Null disables decay.
     */
    #[JsonProperty('decay')]
    public ?LeadScoringConfigDecay $decay;

    /**
     * @var bool $enabled Pausing freezes scores and suppresses pending actions. Enable with at least one rule.
     */
    #[JsonProperty('enabled')]
    public bool $enabled;

    /**
     * @var array<LeadScoringConfigRulesItem> $rules Use each criterion once. Points are signed nonzero integers.
     */
    #[JsonProperty('rules'), ArrayType([LeadScoringConfigRulesItem::class])]
    public array $rules;

    /**
     * @var array<LeadScoringConfigThresholdsItem> $thresholds Unique stage names and scores. Set either destination to null to disable it.
     */
    #[JsonProperty('thresholds'), ArrayType([LeadScoringConfigThresholdsItem::class])]
    public array $thresholds;

    /**
     * @param array{
     *   enabled: bool,
     *   rules: array<LeadScoringConfigRulesItem>,
     *   thresholds: array<LeadScoringConfigThresholdsItem>,
     *   decay?: ?LeadScoringConfigDecay,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->decay = $values['decay'] ?? null;
        $this->enabled = $values['enabled'];
        $this->rules = $values['rules'];
        $this->thresholds = $values['thresholds'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
