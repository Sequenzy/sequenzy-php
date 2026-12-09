<?php

namespace Sequenzy\Webhooks\Requests;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Webhooks\Types\ListInboundDeliveriesWebhooksRequestStatus;

class ListInboundDeliveriesWebhooksRequest extends JsonSerializableType
{
    /**
     * @var ?int $limit
     */
    public ?int $limit;

    /**
     * @var ?value-of<ListInboundDeliveriesWebhooksRequestStatus> $status
     */
    public ?string $status;

    /**
     * @param array{
     *   limit?: ?int,
     *   status?: ?value-of<ListInboundDeliveriesWebhooksRequestStatus>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->limit = $values['limit'] ?? null;
        $this->status = $values['status'] ?? null;
    }
}
