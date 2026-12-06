<?php

namespace Sequenzy\Subscribers\Requests;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Core\Types\ArrayType;

class PreviewSequencesSubscribersRequest extends JsonSerializableType
{
    /**
     * @var ?array<string> $listIds List IDs to preview (max 500). Omit to evaluate workspace default lists, or pass an empty array to evaluate adding with no lists. Do not send together with lists.
     */
    #[JsonProperty('listIds'), ArrayType(['string'])]
    public ?array $listIds;

    /**
     * @var ?array<string> $lists Alias for listIds (max 500), matching POST /api/v1/subscribers. Do not send together with listIds.
     */
    #[JsonProperty('lists'), ArrayType(['string'])]
    public ?array $lists;

    /**
     * @var ?array<string> $tags Tag names to include in the preview (max 100).
     */
    #[JsonProperty('tags'), ArrayType(['string'])]
    public ?array $tags;

    /**
     * @param array{
     *   listIds?: ?array<string>,
     *   lists?: ?array<string>,
     *   tags?: ?array<string>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->listIds = $values['listIds'] ?? null;
        $this->lists = $values['lists'] ?? null;
        $this->tags = $values['tags'] ?? null;
    }
}
