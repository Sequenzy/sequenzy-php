<?php

namespace Sequenzy\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use DateTime;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Core\Types\Date;
use Sequenzy\Core\Types\ArrayType;

class LeadScoreChange extends JsonSerializableType
{
    /**
     * @var DateTime $changedAt
     */
    #[JsonProperty('changedAt'), Date(Date::TYPE_DATETIME)]
    public DateTime $changedAt;

    /**
     * @var int $cursor Increasing workspace change ID. Gaps are possible.
     */
    #[JsonProperty('cursor')]
    public int $cursor;

    /**
     * @var array<string> $entered
     */
    #[JsonProperty('entered'), ArrayType(['string'])]
    public array $entered;

    /**
     * @var array<string> $exited
     */
    #[JsonProperty('exited'), ArrayType(['string'])]
    public array $exited;

    /**
     * @var bool $live Live unrestricted change. This does not indicate delivery or consent.
     */
    #[JsonProperty('live')]
    public bool $live;

    /**
     * @var int $previousScore
     */
    #[JsonProperty('previousScore')]
    public int $previousScore;

    /**
     * @var array<string> $qualified All stages reached after this change.
     */
    #[JsonProperty('qualified'), ArrayType(['string'])]
    public array $qualified;

    /**
     * @var array<LeadReason> $reasons
     */
    #[JsonProperty('reasons'), ArrayType([LeadReason::class])]
    public array $reasons;

    /**
     * @var int $revision
     */
    #[JsonProperty('revision')]
    public int $revision;

    /**
     * @var int $score
     */
    #[JsonProperty('score')]
    public int $score;

    /**
     * @var string $subscriberId
     */
    #[JsonProperty('subscriberId')]
    public string $subscriberId;

    /**
     * @param array{
     *   changedAt: DateTime,
     *   cursor: int,
     *   entered: array<string>,
     *   exited: array<string>,
     *   live: bool,
     *   previousScore: int,
     *   qualified: array<string>,
     *   reasons: array<LeadReason>,
     *   revision: int,
     *   score: int,
     *   subscriberId: string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->changedAt = $values['changedAt'];
        $this->cursor = $values['cursor'];
        $this->entered = $values['entered'];
        $this->exited = $values['exited'];
        $this->live = $values['live'];
        $this->previousScore = $values['previousScore'];
        $this->qualified = $values['qualified'];
        $this->reasons = $values['reasons'];
        $this->revision = $values['revision'];
        $this->score = $values['score'];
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
