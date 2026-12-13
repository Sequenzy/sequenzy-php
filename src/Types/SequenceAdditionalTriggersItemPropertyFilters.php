<?php

namespace Sequenzy\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Core\Types\ArrayType;

class SequenceAdditionalTriggersItemPropertyFilters extends JsonSerializableType
{
    /**
     * @var string $eventName
     */
    #[JsonProperty('eventName')]
    public string $eventName;

    /**
     * @var ?array<SequenceTriggerPropertyFilter> $propertyFilters
     */
    #[JsonProperty('propertyFilters'), ArrayType([SequenceTriggerPropertyFilter::class])]
    public ?array $propertyFilters;

    /**
     * @var value-of<SequenceAdditionalTriggersItemPropertyFiltersTriggerType> $triggerType
     */
    #[JsonProperty('triggerType')]
    public string $triggerType;

    /**
     * @param array{
     *   eventName: string,
     *   triggerType: value-of<SequenceAdditionalTriggersItemPropertyFiltersTriggerType>,
     *   propertyFilters?: ?array<SequenceTriggerPropertyFilter>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->eventName = $values['eventName'];
        $this->propertyFilters = $values['propertyFilters'] ?? null;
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
