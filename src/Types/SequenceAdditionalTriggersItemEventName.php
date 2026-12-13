<?php

namespace Sequenzy\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;

class SequenceAdditionalTriggersItemEventName extends JsonSerializableType
{
    /**
     * @var string $eventName
     */
    #[JsonProperty('eventName')]
    public string $eventName;

    /**
     * @var int $minCount
     */
    #[JsonProperty('minCount')]
    public int $minCount;

    /**
     * @var int $timeWindowDays
     */
    #[JsonProperty('timeWindowDays')]
    public int $timeWindowDays;

    /**
     * @var value-of<SequenceAdditionalTriggersItemEventNameTriggerType> $triggerType
     */
    #[JsonProperty('triggerType')]
    public string $triggerType;

    /**
     * @param array{
     *   eventName: string,
     *   minCount: int,
     *   timeWindowDays: int,
     *   triggerType: value-of<SequenceAdditionalTriggersItemEventNameTriggerType>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->eventName = $values['eventName'];
        $this->minCount = $values['minCount'];
        $this->timeWindowDays = $values['timeWindowDays'];
        $this->triggerType = $values['triggerType'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
