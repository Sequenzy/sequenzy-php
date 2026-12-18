<?php

namespace Sequenzy\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use DateTime;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Core\Types\Date;
use Sequenzy\Core\Types\ArrayType;

class SequenceInboundWebhook extends JsonSerializableType
{
    /**
     * @var ?DateTime $createdAt
     */
    #[JsonProperty('createdAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $createdAt;

    /**
     * @var ?string $eventName
     */
    #[JsonProperty('eventName')]
    public ?string $eventName;

    /**
     * @var ?SequenceInboundWebhookFieldMapping $fieldMapping
     */
    #[JsonProperty('fieldMapping')]
    public ?SequenceInboundWebhookFieldMapping $fieldMapping;

    /**
     * @var ?string $id
     */
    #[JsonProperty('id')]
    public ?string $id;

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
     * @var ?bool $isEnabled
     */
    #[JsonProperty('isEnabled')]
    public ?bool $isEnabled;

    /**
     * @var ?DateTime $lastReceivedAt
     */
    #[JsonProperty('lastReceivedAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $lastReceivedAt;

    /**
     * @var ?SequenceInboundWebhookMappingCheck $mappingCheck Whether the field mapping finds an email in the last payload received, or in a sample saved through this endpoint. An example sample applied from the integration catalog on first setup is not checked. The endpoint answers 200 to every payload it can parse, but skips one without a valid email and creates no subscriber, so a mapping with status email_not_found means received webhooks are being skipped. Null when no mapping is saved.
     */
    #[JsonProperty('mappingCheck')]
    public ?SequenceInboundWebhookMappingCheck $mappingCheck;

    /**
     * @var ?string $name
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var ?value-of<SequenceInboundWebhookOptInMode> $optInMode Opt-in behavior for brand-new contacts created by this webhook. `default` follows workspace double opt-in, `confirmed` subscribes new contacts immediately without double opt-in, and `not_subscribed` creates new contacts as not_subscribed without sending confirmation emails or joining default lists. Existing contacts keep their status.
     */
    #[JsonProperty('optInMode')]
    public ?string $optInMode;

    /**
     * @var ?DateTime $sampleCapturedAt
     */
    #[JsonProperty('sampleCapturedAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $sampleCapturedAt;

    /**
     * @var ?array<string, mixed> $samplePayload
     */
    #[JsonProperty('samplePayload'), ArrayType(['string' => 'mixed'])]
    public ?array $samplePayload;

    /**
     * @var ?string $secret Secret URL token. Treat it as a credential.
     */
    #[JsonProperty('secret')]
    public ?string $secret;

    /**
     * @var ?value-of<SequenceInboundWebhookStatus> $status
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @var ?DateTime $updatedAt
     */
    #[JsonProperty('updatedAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $updatedAt;

    /**
     * @var ?string $url
     */
    #[JsonProperty('url')]
    public ?string $url;

    /**
     * @param array{
     *   createdAt?: ?DateTime,
     *   eventName?: ?string,
     *   fieldMapping?: ?SequenceInboundWebhookFieldMapping,
     *   id?: ?string,
     *   integrationEventKey?: ?string,
     *   integrationSlug?: ?string,
     *   isEnabled?: ?bool,
     *   lastReceivedAt?: ?DateTime,
     *   mappingCheck?: ?SequenceInboundWebhookMappingCheck,
     *   name?: ?string,
     *   optInMode?: ?value-of<SequenceInboundWebhookOptInMode>,
     *   sampleCapturedAt?: ?DateTime,
     *   samplePayload?: ?array<string, mixed>,
     *   secret?: ?string,
     *   status?: ?value-of<SequenceInboundWebhookStatus>,
     *   updatedAt?: ?DateTime,
     *   url?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->createdAt = $values['createdAt'] ?? null;
        $this->eventName = $values['eventName'] ?? null;
        $this->fieldMapping = $values['fieldMapping'] ?? null;
        $this->id = $values['id'] ?? null;
        $this->integrationEventKey = $values['integrationEventKey'] ?? null;
        $this->integrationSlug = $values['integrationSlug'] ?? null;
        $this->isEnabled = $values['isEnabled'] ?? null;
        $this->lastReceivedAt = $values['lastReceivedAt'] ?? null;
        $this->mappingCheck = $values['mappingCheck'] ?? null;
        $this->name = $values['name'] ?? null;
        $this->optInMode = $values['optInMode'] ?? null;
        $this->sampleCapturedAt = $values['sampleCapturedAt'] ?? null;
        $this->samplePayload = $values['samplePayload'] ?? null;
        $this->secret = $values['secret'] ?? null;
        $this->status = $values['status'] ?? null;
        $this->updatedAt = $values['updatedAt'] ?? null;
        $this->url = $values['url'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
