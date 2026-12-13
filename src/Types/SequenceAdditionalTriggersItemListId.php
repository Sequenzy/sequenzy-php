<?php

namespace Sequenzy\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Core\Types\ArrayType;

class SequenceAdditionalTriggersItemListId extends JsonSerializableType
{
    /**
     * @var ?string $listId
     */
    #[JsonProperty('listId')]
    public ?string $listId;

    /**
     * @var ?array<string> $listIds
     */
    #[JsonProperty('listIds'), ArrayType(['string'])]
    public ?array $listIds;

    /**
     * @var ?string $listName
     */
    #[JsonProperty('listName')]
    public ?string $listName;

    /**
     * @var ?value-of<SequenceAdditionalTriggersItemListIdListScope> $listScope
     */
    #[JsonProperty('listScope')]
    public ?string $listScope;

    /**
     * @var value-of<SequenceAdditionalTriggersItemListIdTriggerType> $triggerType
     */
    #[JsonProperty('triggerType')]
    public string $triggerType;

    /**
     * @param array{
     *   triggerType: value-of<SequenceAdditionalTriggersItemListIdTriggerType>,
     *   listId?: ?string,
     *   listIds?: ?array<string>,
     *   listName?: ?string,
     *   listScope?: ?value-of<SequenceAdditionalTriggersItemListIdListScope>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->listId = $values['listId'] ?? null;
        $this->listIds = $values['listIds'] ?? null;
        $this->listName = $values['listName'] ?? null;
        $this->listScope = $values['listScope'] ?? null;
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
