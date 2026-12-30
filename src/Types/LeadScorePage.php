<?php

namespace Sequenzy\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Core\Types\ArrayType;

class LeadScorePage extends JsonSerializableType
{
    /**
     * @var array<LeadScoreChange> $items
     */
    #[JsonProperty('items'), ArrayType([LeadScoreChange::class])]
    public array $items;

    /**
     * @var int $nextCursor Save this workspace cursor after processing the page. It can advance past deleted contacts even on an empty page.
     */
    #[JsonProperty('nextCursor')]
    public int $nextCursor;

    /**
     * @param array{
     *   items: array<LeadScoreChange>,
     *   nextCursor: int,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->items = $values['items'];
        $this->nextCursor = $values['nextCursor'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
