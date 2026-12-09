<?php

namespace Sequenzy\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use DateTime;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Core\Types\Date;
use Sequenzy\Core\Types\Union;

class InboundWebhookDelivery extends JsonSerializableType
{
    /**
     * @var DateTime $createdAt
     */
    #[JsonProperty('createdAt'), Date(Date::TYPE_DATETIME)]
    public DateTime $createdAt;

    /**
     * @var int $durationMs
     */
    #[JsonProperty('durationMs')]
    public int $durationMs;

    /**
     * @var ?string $error
     */
    #[JsonProperty('error')]
    public ?string $error;

    /**
     * @var ?string $eventId
     */
    #[JsonProperty('eventId')]
    public ?string $eventId;

    /**
     * @var ?string $eventName
     */
    #[JsonProperty('eventName')]
    public ?string $eventName;

    /**
     * @var int $httpStatus
     */
    #[JsonProperty('httpStatus')]
    public int $httpStatus;

    /**
     * @var string $id
     */
    #[JsonProperty('id')]
    public string $id;

    /**
     * @var int $payloadBytes
     */
    #[JsonProperty('payloadBytes')]
    public int $payloadBytes;

    /**
     * @var (
     *    array<string, mixed>
     *   |array<mixed>
     * )|null $payloadPreview Size-bounded JSON preview (up to 16 KB) of the received payload, or null when skipped while paused.
     */
    #[JsonProperty('payloadPreview'), Union(['string' => 'mixed'], ['mixed'], 'null')]
    public array|null $payloadPreview;

    /**
     * @var value-of<InboundWebhookDeliveryStatus> $status
     */
    #[JsonProperty('status')]
    public string $status;

    /**
     * @var ?string $subscriberEmail
     */
    #[JsonProperty('subscriberEmail')]
    public ?string $subscriberEmail;

    /**
     * @var ?string $subscriberId
     */
    #[JsonProperty('subscriberId')]
    public ?string $subscriberId;

    /**
     * @var string $webhookId
     */
    #[JsonProperty('webhookId')]
    public string $webhookId;

    /**
     * @param array{
     *   createdAt: DateTime,
     *   durationMs: int,
     *   httpStatus: int,
     *   id: string,
     *   payloadBytes: int,
     *   status: value-of<InboundWebhookDeliveryStatus>,
     *   webhookId: string,
     *   error?: ?string,
     *   eventId?: ?string,
     *   eventName?: ?string,
     *   payloadPreview?: (
     *    array<string, mixed>
     *   |array<mixed>
     * )|null,
     *   subscriberEmail?: ?string,
     *   subscriberId?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->createdAt = $values['createdAt'];
        $this->durationMs = $values['durationMs'];
        $this->error = $values['error'] ?? null;
        $this->eventId = $values['eventId'] ?? null;
        $this->eventName = $values['eventName'] ?? null;
        $this->httpStatus = $values['httpStatus'];
        $this->id = $values['id'];
        $this->payloadBytes = $values['payloadBytes'];
        $this->payloadPreview = $values['payloadPreview'] ?? null;
        $this->status = $values['status'];
        $this->subscriberEmail = $values['subscriberEmail'] ?? null;
        $this->subscriberId = $values['subscriberId'] ?? null;
        $this->webhookId = $values['webhookId'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
