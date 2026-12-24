<?php

namespace Sequenzy\Push\Requests;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Push\Types\EstimatePushCampaignRecipientsRequestPlatformsItem;
use Sequenzy\Core\Types\ArrayType;

class EstimatePushCampaignRecipientsRequest extends JsonSerializableType
{
    /**
     * @var ?bool $includeTimingCoverage Also return timingCoverage, which counts the eligible contacts that local-time delivery and send-time optimization can personalize.
     */
    #[JsonProperty('includeTimingCoverage')]
    public ?bool $includeTimingCoverage;

    /**
     * @var ?array<value-of<EstimatePushCampaignRecipientsRequestPlatformsItem>> $platforms
     */
    #[JsonProperty('platforms'), ArrayType(['string'])]
    public ?array $platforms;

    /**
     * @var array<string, mixed> $targetLists Audience, same shape as campaign targetLists. Filters take the operators listed on the `operator` property of the `FilterLeaf` schema.
     */
    #[JsonProperty('targetLists'), ArrayType(['string' => 'mixed'])]
    public array $targetLists;

    /**
     * @param array{
     *   targetLists: array<string, mixed>,
     *   includeTimingCoverage?: ?bool,
     *   platforms?: ?array<value-of<EstimatePushCampaignRecipientsRequestPlatformsItem>>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->includeTimingCoverage = $values['includeTimingCoverage'] ?? null;
        $this->platforms = $values['platforms'] ?? null;
        $this->targetLists = $values['targetLists'];
    }
}
