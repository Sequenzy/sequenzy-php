<?php

namespace Sequenzy\Webhooks\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Types\InboundWebhookDelivery;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Core\Types\ArrayType;

class ListInboundDeliveriesWebhooksResponse extends JsonSerializableType
{
    /**
     * @var ?array<InboundWebhookDelivery> $deliveries
     */
    #[JsonProperty('deliveries'), ArrayType([InboundWebhookDelivery::class])]
    public ?array $deliveries;

    /**
     * @var ?bool $success
     */
    #[JsonProperty('success')]
    public ?bool $success;

    /**
     * @param array{
     *   deliveries?: ?array<InboundWebhookDelivery>,
     *   success?: ?bool,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->deliveries = $values['deliveries'] ?? null;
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
