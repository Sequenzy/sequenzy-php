<?php

namespace Sequenzy\Webhooks\Requests;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Types\SequenceInboundWebhookFieldMapping;
use Sequenzy\Core\Types\ArrayType;

class CreateInboundWebhooksRequest extends JsonSerializableType
{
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
     * @var string $name
     */
    #[JsonProperty('name')]
    public string $name;

    /**
     * @var ?array<string, mixed> $samplePayload
     */
    #[JsonProperty('samplePayload'), ArrayType(['string' => 'mixed'])]
    public ?array $samplePayload;

    /**
     * @param array{
     *   name: string,
     *   eventName?: ?string,
     *   fieldMapping?: ?SequenceInboundWebhookFieldMapping,
     *   integrationEventKey?: ?string,
     *   integrationSlug?: ?string,
     *   isEnabled?: ?bool,
     *   samplePayload?: ?array<string, mixed>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->eventName = $values['eventName'] ?? null;
        $this->fieldMapping = $values['fieldMapping'] ?? null;
        $this->integrationEventKey = $values['integrationEventKey'] ?? null;
        $this->integrationSlug = $values['integrationSlug'] ?? null;
        $this->isEnabled = $values['isEnabled'] ?? null;
        $this->name = $values['name'];
        $this->samplePayload = $values['samplePayload'] ?? null;
    }
}
