<?php

namespace Sequenzy\Subscribers\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Core\Types\ArrayType;
use Sequenzy\Types\SequenceTriggersSkippedReason;

class CreateSubscribersResponse extends JsonSerializableType
{
    /**
     * @var ?CreateSubscribersResponseOptIn $optIn Present when the subscriber is awaiting double opt-in confirmation.
     */
    #[JsonProperty('optIn')]
    public ?CreateSubscribersResponseOptIn $optIn;

    /**
     * @var ?array<CreateSubscribersResponseSequencesStartedItem> $sequencesStarted Sequences that started an enrollment during this request, in start order.
     */
    #[JsonProperty('sequencesStarted'), ArrayType([CreateSubscribersResponseSequencesStartedItem::class])]
    public ?array $sequencesStarted;

    /**
     * @var ?bool $sequenceTriggersRan
     */
    #[JsonProperty('sequenceTriggersRan')]
    public ?bool $sequenceTriggersRan;

    /**
     * @var ?value-of<SequenceTriggersSkippedReason> $sequenceTriggersSkippedReason
     */
    #[JsonProperty('sequenceTriggersSkippedReason')]
    public ?string $sequenceTriggersSkippedReason;

    /**
     * @var ?CreateSubscribersResponseSubscriber $subscriber
     */
    #[JsonProperty('subscriber')]
    public ?CreateSubscribersResponseSubscriber $subscriber;

    /**
     * @var ?bool $success
     */
    #[JsonProperty('success')]
    public ?bool $success;

    /**
     * @var ?array<string> $warnings
     */
    #[JsonProperty('warnings'), ArrayType(['string'])]
    public ?array $warnings;

    /**
     * @param array{
     *   optIn?: ?CreateSubscribersResponseOptIn,
     *   sequencesStarted?: ?array<CreateSubscribersResponseSequencesStartedItem>,
     *   sequenceTriggersRan?: ?bool,
     *   sequenceTriggersSkippedReason?: ?value-of<SequenceTriggersSkippedReason>,
     *   subscriber?: ?CreateSubscribersResponseSubscriber,
     *   success?: ?bool,
     *   warnings?: ?array<string>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->optIn = $values['optIn'] ?? null;
        $this->sequencesStarted = $values['sequencesStarted'] ?? null;
        $this->sequenceTriggersRan = $values['sequenceTriggersRan'] ?? null;
        $this->sequenceTriggersSkippedReason = $values['sequenceTriggersSkippedReason'] ?? null;
        $this->subscriber = $values['subscriber'] ?? null;
        $this->success = $values['success'] ?? null;
        $this->warnings = $values['warnings'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
