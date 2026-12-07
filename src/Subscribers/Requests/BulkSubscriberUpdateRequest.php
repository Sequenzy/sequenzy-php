<?php

namespace Sequenzy\Subscribers\Requests;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Subscribers\Types\BulkSubscriberUpdateRequestCustomAttributesStrategy;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Subscribers\Types\BulkSubscriberUpdateRequestOnlyIfStatusItem;
use Sequenzy\Core\Types\ArrayType;
use Sequenzy\Types\BulkSubscriberUpdateItem;

class BulkSubscriberUpdateRequest extends JsonSerializableType
{
    /**
     * @var ?value-of<BulkSubscriberUpdateRequestCustomAttributesStrategy> $customAttributesStrategy Default strategy for applying customAttributes across the batch. Defaults to merge so setting one attribute preserves existing attributes.
     */
    #[JsonProperty('customAttributesStrategy')]
    public ?string $customAttributesStrategy;

    /**
     * @var ?array<value-of<BulkSubscriberUpdateRequestOnlyIfStatusItem>> $onlyIfStatus Optional current-status guard applied atomically to every item in the batch unless overridden per item. Contacts whose current status is not in this list are skipped with outcome skipped and reason status_mismatch.
     */
    #[JsonProperty('onlyIfStatus'), ArrayType(['string'])]
    public ?array $onlyIfStatus;

    /**
     * @var array<BulkSubscriberUpdateItem> $subscribers Subscriber updates to apply (1 to 500 items). Duplicate references to the same contact in one request are applied sequentially in input order.
     */
    #[JsonProperty('subscribers'), ArrayType([BulkSubscriberUpdateItem::class])]
    public array $subscribers;

    /**
     * @var ?bool $triggerAutomations Whether field-changed or tag-added automations may run for these updates. Defaults to false and requires the automations:trigger scope when true.
     */
    #[JsonProperty('triggerAutomations')]
    public ?bool $triggerAutomations;

    /**
     * @param array{
     *   subscribers: array<BulkSubscriberUpdateItem>,
     *   customAttributesStrategy?: ?value-of<BulkSubscriberUpdateRequestCustomAttributesStrategy>,
     *   onlyIfStatus?: ?array<value-of<BulkSubscriberUpdateRequestOnlyIfStatusItem>>,
     *   triggerAutomations?: ?bool,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->customAttributesStrategy = $values['customAttributesStrategy'] ?? null;
        $this->onlyIfStatus = $values['onlyIfStatus'] ?? null;
        $this->subscribers = $values['subscribers'];
        $this->triggerAutomations = $values['triggerAutomations'] ?? null;
    }
}
