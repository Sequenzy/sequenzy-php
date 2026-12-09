<?php

namespace Sequenzy\Webhooks\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Types\InboundWebhookDetail;

class RotateInboundSecretWebhooksResponse extends JsonSerializableType
{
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
     *   success?: ?bool,
     *   webhook?: ?InboundWebhookDetail,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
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
