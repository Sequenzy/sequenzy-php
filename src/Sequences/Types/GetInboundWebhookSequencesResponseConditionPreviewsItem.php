<?php

namespace Sequenzy\Sequences\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Core\Types\ArrayType;
use Sequenzy\Core\Types\Union;

class GetInboundWebhookSequencesResponseConditionPreviewsItem extends JsonSerializableType
{
    /**
     * @var string $nodeId
     */
    #[JsonProperty('nodeId')]
    public string $nodeId;

    /**
     * @var ?string $outcome First match (path_1, path_2, etc.), else, match or no_match. Null if the sample cannot decide.
     */
    #[JsonProperty('outcome')]
    public ?string $outcome;

    /**
     * @var array<?GetInboundWebhookSequencesResponseConditionPreviewsItemResultsItem> $results In rule order. Non-trigger conditions have null entries.
     */
    #[JsonProperty('results'), ArrayType([new Union(GetInboundWebhookSequencesResponseConditionPreviewsItemResultsItem::class, 'null')])]
    public array $results;

    /**
     * @param array{
     *   nodeId: string,
     *   results: array<?GetInboundWebhookSequencesResponseConditionPreviewsItemResultsItem>,
     *   outcome?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->nodeId = $values['nodeId'];
        $this->outcome = $values['outcome'] ?? null;
        $this->results = $values['results'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
