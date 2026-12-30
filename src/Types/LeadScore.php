<?php

namespace Sequenzy\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use DateTime;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Core\Types\Date;
use Sequenzy\Core\Types\ArrayType;

class LeadScore extends JsonSerializableType
{
    /**
     * @var ?DateTime $decayAt Next reduction if the contact stays inactive.
     */
    #[JsonProperty('decayAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $decayAt;

    /**
     * @var bool $enabled
     */
    #[JsonProperty('enabled')]
    public bool $enabled;

    /**
     * @var array<LeadScoreChange> $history
     */
    #[JsonProperty('history'), ArrayType([LeadScoreChange::class])]
    public array $history;

    /**
     * @var ?DateTime $lastActivity Last observed activity or initial scoring baseline.
     */
    #[JsonProperty('lastActivity'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $lastActivity;

    /**
     * @var array<LeadReason> $profile
     */
    #[JsonProperty('profile'), ArrayType([LeadReason::class])]
    public array $profile;

    /**
     * @var array<string> $qualified
     */
    #[JsonProperty('qualified'), ArrayType(['string'])]
    public array $qualified;

    /**
     * @var bool $refreshing The score has yet to reflect the current revision.
     */
    #[JsonProperty('refreshing')]
    public bool $refreshing;

    /**
     * @var int $score
     */
    #[JsonProperty('score')]
    public int $score;

    /**
     * @var bool $stalled The workspace refresh is overdue.
     */
    #[JsonProperty('stalled')]
    public bool $stalled;

    /**
     * @var string $subscriberId
     */
    #[JsonProperty('subscriberId')]
    public string $subscriberId;

    /**
     * @param array{
     *   enabled: bool,
     *   history: array<LeadScoreChange>,
     *   profile: array<LeadReason>,
     *   qualified: array<string>,
     *   refreshing: bool,
     *   score: int,
     *   stalled: bool,
     *   subscriberId: string,
     *   decayAt?: ?DateTime,
     *   lastActivity?: ?DateTime,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->decayAt = $values['decayAt'] ?? null;
        $this->enabled = $values['enabled'];
        $this->history = $values['history'];
        $this->lastActivity = $values['lastActivity'] ?? null;
        $this->profile = $values['profile'];
        $this->qualified = $values['qualified'];
        $this->refreshing = $values['refreshing'];
        $this->score = $values['score'];
        $this->stalled = $values['stalled'];
        $this->subscriberId = $values['subscriberId'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
