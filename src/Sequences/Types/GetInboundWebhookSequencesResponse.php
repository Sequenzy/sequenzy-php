<?php

namespace Sequenzy\Sequences\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Core\Types\ArrayType;
use Sequenzy\Types\SequenceInboundWebhook;

class GetInboundWebhookSequencesResponse extends JsonSerializableType
{
    /**
     * @var ?array<GetInboundWebhookSequencesResponseConditionPreviewsItem> $conditionPreviews Saved trigger decisions, null without a sample and empty without trigger-data rules. Each step is evaluated independently.
     */
    #[JsonProperty('conditionPreviews'), ArrayType([GetInboundWebhookSequencesResponseConditionPreviewsItem::class])]
    public ?array $conditionPreviews;

    /**
     * @var ?bool $success
     */
    #[JsonProperty('success')]
    public ?bool $success;

    /**
     * @var ?SequenceInboundWebhook $webhook
     */
    #[JsonProperty('webhook')]
    public ?SequenceInboundWebhook $webhook;

    /**
     * @param array{
     *   conditionPreviews?: ?array<GetInboundWebhookSequencesResponseConditionPreviewsItem>,
     *   success?: ?bool,
     *   webhook?: ?SequenceInboundWebhook,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->conditionPreviews = $values['conditionPreviews'] ?? null;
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
