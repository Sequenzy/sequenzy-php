<?php

namespace Sequenzy\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Traits\InboundWebhookSummary;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Core\Types\ArrayType;
use DateTime;

class InboundWebhookDetail extends JsonSerializableType
{
    use InboundWebhookSummary;

    /**
     * @var ?array<string, mixed> $customIntegration
     */
    #[JsonProperty('customIntegration'), ArrayType(['string' => 'mixed'])]
    public ?array $customIntegration;

    /**
     * @var ?array<string, mixed> $samplePayload
     */
    #[JsonProperty('samplePayload'), ArrayType(['string' => 'mixed'])]
    public ?array $samplePayload;

    /**
     * @var string $secret Secret URL token. Treat it as a credential.
     */
    #[JsonProperty('secret')]
    public string $secret;

    /**
     * @var string $url
     */
    #[JsonProperty('url')]
    public string $url;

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
     *   secret: string,
     *   url: string,
     *   attachedSequence?: ?InboundWebhookAttachedSequence,
     *   fieldMapping?: ?SequenceInboundWebhookFieldMapping,
     *   integrationEventKey?: ?string,
     *   integrationSlug?: ?string,
     *   lastReceivedAt?: ?DateTime,
     *   mappingCheck?: ?array<string, mixed>,
     *   optInMode?: ?value-of<InboundWebhookSummaryOptInMode>,
     *   sampleCapturedAt?: ?DateTime,
     *   customIntegration?: ?array<string, mixed>,
     *   samplePayload?: ?array<string, mixed>,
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
        $this->customIntegration = $values['customIntegration'] ?? null;
        $this->samplePayload = $values['samplePayload'] ?? null;
        $this->secret = $values['secret'];
        $this->url = $values['url'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
