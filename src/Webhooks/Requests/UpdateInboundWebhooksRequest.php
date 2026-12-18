<?php

namespace Sequenzy\Webhooks\Requests;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Types\SequenceInboundWebhookFieldMapping;
use Sequenzy\Webhooks\Types\UpdateInboundWebhooksRequestOptInMode;
use Sequenzy\Core\Types\ArrayType;

class UpdateInboundWebhooksRequest extends JsonSerializableType
{
    /**
     * @var ?bool $clearFieldMapping
     */
    #[JsonProperty('clearFieldMapping')]
    public ?bool $clearFieldMapping;

    /**
     * @var ?bool $clearSamplePayload
     */
    #[JsonProperty('clearSamplePayload')]
    public ?bool $clearSamplePayload;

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
     * @var ?bool $isEnabled
     */
    #[JsonProperty('isEnabled')]
    public ?bool $isEnabled;

    /**
     * @var ?string $name
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var ?value-of<UpdateInboundWebhooksRequestOptInMode> $optInMode Opt-in behavior for brand-new contacts (`default` follows workspace double opt-in; `confirmed` subscribes brand-new contacts immediately; `not_subscribed` adds brand-new contacts as not_subscribed without confirmation emails or default lists; existing contacts keep their status).
     */
    #[JsonProperty('optInMode')]
    public ?string $optInMode;

    /**
     * @var ?array<string, mixed> $samplePayload
     */
    #[JsonProperty('samplePayload'), ArrayType(['string' => 'mixed'])]
    public ?array $samplePayload;

    /**
     * @param array{
     *   clearFieldMapping?: ?bool,
     *   clearSamplePayload?: ?bool,
     *   eventName?: ?string,
     *   fieldMapping?: ?SequenceInboundWebhookFieldMapping,
     *   isEnabled?: ?bool,
     *   name?: ?string,
     *   optInMode?: ?value-of<UpdateInboundWebhooksRequestOptInMode>,
     *   samplePayload?: ?array<string, mixed>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->clearFieldMapping = $values['clearFieldMapping'] ?? null;
        $this->clearSamplePayload = $values['clearSamplePayload'] ?? null;
        $this->eventName = $values['eventName'] ?? null;
        $this->fieldMapping = $values['fieldMapping'] ?? null;
        $this->isEnabled = $values['isEnabled'] ?? null;
        $this->name = $values['name'] ?? null;
        $this->optInMode = $values['optInMode'] ?? null;
        $this->samplePayload = $values['samplePayload'] ?? null;
    }
}
