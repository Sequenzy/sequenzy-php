<?php

namespace Sequenzy\Traits;

use Sequenzy\Types\InboundWebhookAttachedSequence;
use DateTime;
use Sequenzy\Types\SequenceInboundWebhookFieldMapping;
use Sequenzy\Types\InboundWebhookSummaryOptInMode;
use Sequenzy\Types\InboundWebhookSummaryStatus;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Core\Types\Date;
use Sequenzy\Core\Types\ArrayType;

/**
 * @property ?InboundWebhookAttachedSequence $attachedSequence
 * @property DateTime $createdAt
 * @property string $eventName
 * @property ?SequenceInboundWebhookFieldMapping $fieldMapping
 * @property string $id
 * @property ?string $integrationEventKey
 * @property ?string $integrationSlug
 * @property bool $isEnabled
 * @property ?DateTime $lastReceivedAt
 * @property ?array<string, mixed> $mappingCheck
 * @property string $name
 * @property ?value-of<InboundWebhookSummaryOptInMode> $optInMode
 * @property ?DateTime $sampleCapturedAt
 * @property string $secretPrefix
 * @property value-of<InboundWebhookSummaryStatus> $status
 * @property DateTime $updatedAt
 */
trait InboundWebhookSummary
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
}
