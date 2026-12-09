<?php

namespace Sequenzy\Webhooks\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Types\InboundWebhookDetail;

class DetachInboundWebhooksResponse extends JsonSerializableType
{
    /**
     * @var ?DetachInboundWebhooksResponseConvertedSequence $convertedSequence
     */
    #[JsonProperty('convertedSequence')]
    public ?DetachInboundWebhooksResponseConvertedSequence $convertedSequence;

    /**
     * @var ?bool $detached
     */
    #[JsonProperty('detached')]
    public ?bool $detached;

    /**
     * @var ?bool $success
     */
    #[JsonProperty('success')]
    public ?bool $success;

    /**
     * @var ?InboundWebhookDetail $webhook
     */
    #[JsonProperty('webhook')]
    public ?InboundWebhookDetail $webhook;

    /**
     * @param array{
     *   convertedSequence?: ?DetachInboundWebhooksResponseConvertedSequence,
     *   detached?: ?bool,
     *   success?: ?bool,
     *   webhook?: ?InboundWebhookDetail,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->convertedSequence = $values['convertedSequence'] ?? null;
        $this->detached = $values['detached'] ?? null;
        $this->success = $values['success'] ?? null;
        $this->webhook = $values['webhook'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
