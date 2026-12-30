<?php

namespace Sequenzy\Integrations\Requests;

use Sequenzy\Core\Json\JsonSerializableType;

class GetSalesforceSettingsRequest extends JsonSerializableType
{
    /**
     * @var ?bool $catalog Include up to 2,000 recently modified visible Salesforce Campaigns and available Lead and Contact checkboxes.
     */
    public ?bool $catalog;

    /**
     * @param array{
     *   catalog?: ?bool,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->catalog = $values['catalog'] ?? null;
    }
}
