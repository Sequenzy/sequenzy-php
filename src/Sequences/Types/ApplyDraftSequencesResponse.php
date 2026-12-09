<?php

namespace Sequenzy\Sequences\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Core\Types\ArrayType;

class ApplyDraftSequencesResponse extends JsonSerializableType
{
    /**
     * @var ?bool $autoMerged
     */
    #[JsonProperty('autoMerged')]
    public ?bool $autoMerged;

    /**
     * @var ?array<array<string, mixed>> $conflicts
     */
    #[JsonProperty('conflicts'), ArrayType([['string' => 'mixed']])]
    public ?array $conflicts;

    /**
     * @var ?bool $dryRun
     */
    #[JsonProperty('dryRun')]
    public ?bool $dryRun;

    /**
     * @var ?array<string, mixed> $impact
     */
    #[JsonProperty('impact'), ArrayType(['string' => 'mixed'])]
    public ?array $impact;

    /**
     * @var ?bool $stale
     */
    #[JsonProperty('stale')]
    public ?bool $stale;

    /**
     * @var ?bool $success
     */
    #[JsonProperty('success')]
    public ?bool $success;

    /**
     * @var ?array<string, mixed> $version
     */
    #[JsonProperty('version'), ArrayType(['string' => 'mixed'])]
    public ?array $version;

    /**
     * @param array{
     *   autoMerged?: ?bool,
     *   conflicts?: ?array<array<string, mixed>>,
     *   dryRun?: ?bool,
     *   impact?: ?array<string, mixed>,
     *   stale?: ?bool,
     *   success?: ?bool,
     *   version?: ?array<string, mixed>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->autoMerged = $values['autoMerged'] ?? null;
        $this->conflicts = $values['conflicts'] ?? null;
        $this->dryRun = $values['dryRun'] ?? null;
        $this->impact = $values['impact'] ?? null;
        $this->stale = $values['stale'] ?? null;
        $this->success = $values['success'] ?? null;
        $this->version = $values['version'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
