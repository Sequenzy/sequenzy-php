<?php

namespace Sequenzy\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;

class SequenceAdditionalTriggersItemInactiveDays extends JsonSerializableType
{
    /**
     * @var string $eventName
     */
    #[JsonProperty('eventName')]
    public string $eventName;

    /**
     * @var int $inactiveDays
     */
    #[JsonProperty('inactiveDays')]
    public int $inactiveDays;

    /**
     * @var ?value-of<SequenceAdditionalTriggersItemInactiveDaysInactivityBaseline> $inactivityBaseline
     */
    #[JsonProperty('inactivityBaseline')]
    public ?string $inactivityBaseline;

    /**
     * @var value-of<SequenceAdditionalTriggersItemInactiveDaysTriggerType> $triggerType
     */
    #[JsonProperty('triggerType')]
    public string $triggerType;

    /**
     * @param array{
     *   eventName: string,
     *   inactiveDays: int,
     *   triggerType: value-of<SequenceAdditionalTriggersItemInactiveDaysTriggerType>,
     *   inactivityBaseline?: ?value-of<SequenceAdditionalTriggersItemInactiveDaysInactivityBaseline>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->eventName = $values['eventName'];
        $this->inactiveDays = $values['inactiveDays'];
        $this->inactivityBaseline = $values['inactivityBaseline'] ?? null;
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
