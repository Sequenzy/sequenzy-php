<?php

namespace Sequenzy\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;
use DateTime;
use Sequenzy\Core\Types\Date;
use Sequenzy\Core\Types\ArrayType;

class Segment extends JsonSerializableType
{
    /**
     * @var ?int $activeSubscriberCount Active matched contacts eligible for campaigns, or null when a count is unavailable.
     */
    #[JsonProperty('activeSubscriberCount')]
    public ?int $activeSubscriberCount;

    /**
     * @var ?bool $approximate Present and true when counts were served from a cached snapshot rather than recomputed live.
     */
    #[JsonProperty('approximate')]
    public ?bool $approximate;

    /**
     * @var ?DateTime $countedAt ISO 8601 timestamp when the returned count was computed.
     */
    #[JsonProperty('countedAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $countedAt;

    /**
     * @var ?bool $countUnavailable Present and true when no cached count was available or a live count exceeded its time budget.
     */
    #[JsonProperty('countUnavailable')]
    public ?bool $countUnavailable;

    /**
     * @var ?value-of<SegmentFilterJoinOperator> $filterJoinOperator
     */
    #[JsonProperty('filterJoinOperator')]
    public ?string $filterJoinOperator;

    /**
     * @var ?array<FilterLeaf> $filters Legacy v1 flat filters, or flattened leaves for v2 responses.
     */
    #[JsonProperty('filters'), ArrayType([FilterLeaf::class])]
    public ?array $filters;

    /**
     * @var ?value-of<SegmentFormat> $format
     */
    #[JsonProperty('format')]
    public ?string $format;

    /**
     * @var ?string $id
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?string $name
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var ?FilterGroup $root
     */
    #[JsonProperty('root')]
    public ?FilterGroup $root;

    /**
     * @var ?int $subscriberCount Total matched contacts of any status, or null when a count is unavailable.
     */
    #[JsonProperty('subscriberCount')]
    public ?int $subscriberCount;

    /**
     * @param array{
     *   activeSubscriberCount?: ?int,
     *   approximate?: ?bool,
     *   countedAt?: ?DateTime,
     *   countUnavailable?: ?bool,
     *   filterJoinOperator?: ?value-of<SegmentFilterJoinOperator>,
     *   filters?: ?array<FilterLeaf>,
     *   format?: ?value-of<SegmentFormat>,
     *   id?: ?string,
     *   name?: ?string,
     *   root?: ?FilterGroup,
     *   subscriberCount?: ?int,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->activeSubscriberCount = $values['activeSubscriberCount'] ?? null;
        $this->approximate = $values['approximate'] ?? null;
        $this->countedAt = $values['countedAt'] ?? null;
        $this->countUnavailable = $values['countUnavailable'] ?? null;
        $this->filterJoinOperator = $values['filterJoinOperator'] ?? null;
        $this->filters = $values['filters'] ?? null;
        $this->format = $values['format'] ?? null;
        $this->id = $values['id'] ?? null;
        $this->name = $values['name'] ?? null;
        $this->root = $values['root'] ?? null;
        $this->subscriberCount = $values['subscriberCount'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
