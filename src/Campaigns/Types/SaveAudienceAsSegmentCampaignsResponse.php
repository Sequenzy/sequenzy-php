<?php

namespace Sequenzy\Campaigns\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Core\Types\ArrayType;

class SaveAudienceAsSegmentCampaignsResponse extends JsonSerializableType
{
    /**
     * @var ?string $campaignId
     */
    #[JsonProperty('campaignId')]
    public ?string $campaignId;

    /**
     * @var ?bool $includesOpenerExclusions
     */
    #[JsonProperty('includesOpenerExclusions')]
    public ?bool $includesOpenerExclusions;

    /**
     * @var ?bool $omitsManualAdjustments
     */
    #[JsonProperty('omitsManualAdjustments')]
    public ?bool $omitsManualAdjustments;

    /**
     * @var ?SaveAudienceAsSegmentCampaignsResponseSegment $segment
     */
    #[JsonProperty('segment')]
    public ?SaveAudienceAsSegmentCampaignsResponseSegment $segment;

    /**
     * @var ?bool $success
     */
    #[JsonProperty('success')]
    public ?bool $success;

    /**
     * @var ?array<string> $warnings
     */
    #[JsonProperty('warnings'), ArrayType(['string'])]
    public ?array $warnings;

    /**
     * @param array{
     *   campaignId?: ?string,
     *   includesOpenerExclusions?: ?bool,
     *   omitsManualAdjustments?: ?bool,
     *   segment?: ?SaveAudienceAsSegmentCampaignsResponseSegment,
     *   success?: ?bool,
     *   warnings?: ?array<string>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->campaignId = $values['campaignId'] ?? null;
        $this->includesOpenerExclusions = $values['includesOpenerExclusions'] ?? null;
        $this->omitsManualAdjustments = $values['omitsManualAdjustments'] ?? null;
        $this->segment = $values['segment'] ?? null;
        $this->success = $values['success'] ?? null;
        $this->warnings = $values['warnings'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
