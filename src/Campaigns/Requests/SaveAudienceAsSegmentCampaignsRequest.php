<?php

namespace Sequenzy\Campaigns\Requests;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;

class SaveAudienceAsSegmentCampaignsRequest extends JsonSerializableType
{
    /**
     * @var ?string $description Optional segment description.
     */
    #[JsonProperty('description')]
    public ?string $description;

    /**
     * @var ?string $name Segment name (unique per company). Defaults to "<campaign name> audience" when omitted.
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @param array{
     *   description?: ?string,
     *   name?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->description = $values['description'] ?? null;
        $this->name = $values['name'] ?? null;
    }
}
