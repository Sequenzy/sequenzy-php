<?php

namespace Sequenzy\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;
use DateTime;
use Sequenzy\Core\Types\Date;
use Sequenzy\Core\Types\ArrayType;

class InboundWebhookSummary extends JsonSerializableType
{
    /**
     * @var ?InboundWebhookAttachedSequence $attachedSequence
     */
    #[JsonProperty('attachedSequence')]
    public ?InboundWebhookAttachedSequence $attachedSequence;

    /**
     * @var DateTime $createdAt
     */
    #[JsonProperty('createdAt'), Date(Date::TYPE_DATETIME)]
    public DateTime $createdAt;

    /**
     * @var string $eventName
     */
    #[JsonProperty('eventName')]
    public string $eventName;

    /**
     * @var ?SequenceInboundWebhookFieldMapping $fieldMapping
     */
    #[JsonProperty('fieldMapping')]
    public ?SequenceInboundWebhookFieldMapping $fieldMapping;

    /**
     * @var string $id
     */
    #[JsonProperty('id')]
    public string $id;

    /**
     * @var ?string $integrationEventKey
     */
    #[JsonProperty('integrationEventKey')]
    public ?string $integrationEventKey;

    /**
     * @var ?string $integrationSlug
     */
    #[JsonProperty('integrationSlug')]
    public ?string $integrationSlug;

    /**
     * @var bool $isEnabled
     */
    #[JsonProperty('isEnabled')]
    public bool $isEnabled;

    /**
     * @var ?DateTime $lastReceivedAt
     */
    #[JsonProperty('lastReceivedAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $lastReceivedAt;

    /**
     * @var ?array<string, mixed> $mappingCheck
     */
    #[JsonProperty('mappingCheck'), ArrayType(['string' => 'mixed'])]
    public ?array $mappingCheck;

    /**
     * @var string $name
     */
    #[JsonProperty('name')]
    public string $name;

    /**
     * @var ?value-of<InboundWebhookSummaryOptInMode> $optInMode Opt-in behavior for brand-new contacts created by this webhook. `default` follows workspace double opt-in, `confirmed` skips workspace double opt-in, and `not_subscribed` records new contacts without subscribing them or sending confirmation emails. Existing contacts keep their status.
     */
    #[JsonProperty('optInMode')]
    public ?string $optInMode;

    /**
     * @var ?DateTime $sampleCapturedAt
     */
    #[JsonProperty('sampleCapturedAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $sampleCapturedAt;

    /**
     * @var string $secretPrefix Masked prefix of the secret token; full URLs are only returned by write-scoped endpoints.
     */
    #[JsonProperty('secretPrefix')]
    public string $secretPrefix;

    /**
     * @var value-of<InboundWebhookSummaryStatus> $status
     */
    #[JsonProperty('status')]
    public string $status;

    /**
     * @var DateTime $updatedAt
     */
    #[JsonProperty('updatedAt'), Date(Date::TYPE_DATETIME)]
    public DateTime $updatedAt;

    /**
     * @param array{
     *   createdAt: DateTime,
     *   eventName: string,
     *   id: string,
     *   isEnabled: bool,
     *   name: string,
     *   secretPrefix: string,
     *   status: value-of<InboundWebhookSummaryStatus>,
     *   updatedAt: DateTime,
     *   attachedSequence?: ?InboundWebhookAttachedSequence,
     *   fieldMapping?: ?SequenceInboundWebhookFieldMapping,
     *   integrationEventKey?: ?string,
     *   integrationSlug?: ?string,
     *   lastReceivedAt?: ?DateTime,
     *   mappingCheck?: ?array<string, mixed>,
     *   optInMode?: ?value-of<InboundWebhookSummaryOptInMode>,
     *   sampleCapturedAt?: ?DateTime,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->attachedSequence = $values['attachedSequence'] ?? null;
        $this->createdAt = $values['createdAt'];
        $this->eventName = $values['eventName'];
        $this->fieldMapping = $values['fieldMapping'] ?? null;
        $this->id = $values['id'];
        $this->integrationEventKey = $values['integrationEventKey'] ?? null;
        $this->integrationSlug = $values['integrationSlug'] ?? null;
        $this->isEnabled = $values['isEnabled'];
        $this->lastReceivedAt = $values['lastReceivedAt'] ?? null;
        $this->mappingCheck = $values['mappingCheck'] ?? null;
        $this->name = $values['name'];
        $this->optInMode = $values['optInMode'] ?? null;
        $this->sampleCapturedAt = $values['sampleCapturedAt'] ?? null;
        $this->secretPrefix = $values['secretPrefix'];
        $this->status = $values['status'];
        $this->updatedAt = $values['updatedAt'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
