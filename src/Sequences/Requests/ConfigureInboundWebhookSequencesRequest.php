<?php

namespace Sequenzy\Sequences\Requests;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Types\SequenceInboundWebhookFieldMapping;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Sequences\Types\ConfigureInboundWebhookSequencesRequestOptInMode;
use Sequenzy\Core\Types\ArrayType;

class ConfigureInboundWebhookSequencesRequest extends JsonSerializableType
{
    /**
     * @var ?SequenceInboundWebhookFieldMapping $fieldMapping
     */
    #[JsonProperty('fieldMapping')]
    public ?SequenceInboundWebhookFieldMapping $fieldMapping;

    /**
     * @var ?value-of<ConfigureInboundWebhookSequencesRequestOptInMode> $optInMode Opt-in behavior for brand-new contacts created by this webhook (`default` follows workspace double opt-in; `confirmed` subscribes brand-new contacts immediately; `not_subscribed` adds brand-new contacts as not_subscribed without confirmation emails or default lists; existing contacts keep their status).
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
     *   fieldMapping?: ?SequenceInboundWebhookFieldMapping,
     *   optInMode?: ?value-of<ConfigureInboundWebhookSequencesRequestOptInMode>,
     *   samplePayload?: ?array<string, mixed>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->fieldMapping = $values['fieldMapping'] ?? null;
        $this->optInMode = $values['optInMode'] ?? null;
        $this->samplePayload = $values['samplePayload'] ?? null;
    }
}
