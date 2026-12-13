<?php

namespace Sequenzy\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Core\Types\ArrayType;

class SequenceAdditionalTriggersItemFieldFromValue extends JsonSerializableType
{
    /**
     * @var ?string $fieldFromValue
     */
    #[JsonProperty('fieldFromValue')]
    public ?string $fieldFromValue;

    /**
     * @var string $fieldName
     */
    #[JsonProperty('fieldName')]
    public string $fieldName;

    /**
     * @var ?value-of<SequenceAdditionalTriggersItemFieldFromValueFieldOperator> $fieldOperator
     */
    #[JsonProperty('fieldOperator')]
    public ?string $fieldOperator;

    /**
     * @var ?string $fieldValue
     */
    #[JsonProperty('fieldValue')]
    public ?string $fieldValue;

    /**
     * @var ?array<string> $fieldValues
     */
    #[JsonProperty('fieldValues'), ArrayType(['string'])]
    public ?array $fieldValues;

    /**
     * @var value-of<SequenceAdditionalTriggersItemFieldFromValueTriggerType> $triggerType
     */
    #[JsonProperty('triggerType')]
    public string $triggerType;

    /**
     * @param array{
     *   fieldName: string,
     *   triggerType: value-of<SequenceAdditionalTriggersItemFieldFromValueTriggerType>,
     *   fieldFromValue?: ?string,
     *   fieldOperator?: ?value-of<SequenceAdditionalTriggersItemFieldFromValueFieldOperator>,
     *   fieldValue?: ?string,
     *   fieldValues?: ?array<string>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->fieldFromValue = $values['fieldFromValue'] ?? null;
        $this->fieldName = $values['fieldName'];
        $this->fieldOperator = $values['fieldOperator'] ?? null;
        $this->fieldValue = $values['fieldValue'] ?? null;
        $this->fieldValues = $values['fieldValues'] ?? null;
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
