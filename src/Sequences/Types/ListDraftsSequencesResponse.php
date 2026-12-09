<?php

namespace Sequenzy\Sequences\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Core\Types\ArrayType;

class ListDraftsSequencesResponse extends JsonSerializableType
{
    /**
     * @var ?array<array<string, mixed>> $drafts
     */
    #[JsonProperty('drafts'), ArrayType([['string' => 'mixed']])]
    public ?array $drafts;

    /**
     * @var ?int $openDraftCount
     */
    #[JsonProperty('openDraftCount')]
    public ?int $openDraftCount;

    /**
     * @var ?bool $success
     */
    #[JsonProperty('success')]
    public ?bool $success;

    /**
     * @param array{
     *   drafts?: ?array<array<string, mixed>>,
     *   openDraftCount?: ?int,
     *   success?: ?bool,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->drafts = $values['drafts'] ?? null;
        $this->openDraftCount = $values['openDraftCount'] ?? null;
        $this->success = $values['success'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
