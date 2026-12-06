<?php

namespace Sequenzy\Subscribers\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Core\Types\ArrayType;

class PreviewSequencesSubscribersResponse extends JsonSerializableType
{
    /**
     * @var ?array<PreviewSequencesSubscribersResponseSequencesItem> $sequences
     */
    #[JsonProperty('sequences'), ArrayType([PreviewSequencesSubscribersResponseSequencesItem::class])]
    public ?array $sequences;

    /**
     * @var ?bool $success
     */
    #[JsonProperty('success')]
    public ?bool $success;

    /**
     * @param array{
     *   sequences?: ?array<PreviewSequencesSubscribersResponseSequencesItem>,
     *   success?: ?bool,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->sequences = $values['sequences'] ?? null;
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
