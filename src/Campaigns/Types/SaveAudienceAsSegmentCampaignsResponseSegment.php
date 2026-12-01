<?php

namespace Sequenzy\Campaigns\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Core\Types\ArrayType;

class SaveAudienceAsSegmentCampaignsResponseSegment extends JsonSerializableType
{
    /**
     * @var ?value-of<SaveAudienceAsSegmentCampaignsResponseSegmentFilterJoinOperator> $filterJoinOperator
     */
    #[JsonProperty('filterJoinOperator')]
    public ?string $filterJoinOperator;

    /**
     * @var ?array<array<string, mixed>> $filters
     */
    #[JsonProperty('filters'), ArrayType([['string' => 'mixed']])]
    public ?array $filters;

    /**
     * @var ?value-of<SaveAudienceAsSegmentCampaignsResponseSegmentFormat> $format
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
     * @var ?array<string, mixed> $root
     */
    #[JsonProperty('root'), ArrayType(['string' => 'mixed'])]
    public ?array $root;

    /**
     * @param array{
     *   filterJoinOperator?: ?value-of<SaveAudienceAsSegmentCampaignsResponseSegmentFilterJoinOperator>,
     *   filters?: ?array<array<string, mixed>>,
     *   format?: ?value-of<SaveAudienceAsSegmentCampaignsResponseSegmentFormat>,
     *   id?: ?string,
     *   name?: ?string,
     *   root?: ?array<string, mixed>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->filterJoinOperator = $values['filterJoinOperator'] ?? null;
        $this->filters = $values['filters'] ?? null;
        $this->format = $values['format'] ?? null;
        $this->id = $values['id'] ?? null;
        $this->name = $values['name'] ?? null;
        $this->root = $values['root'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
