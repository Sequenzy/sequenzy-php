<?php

namespace Sequenzy\Subscribers\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;

class PreviewSequencesSubscribersResponseSequencesItemTrigger extends JsonSerializableType
{
    /**
     * @var ?string $listId
     */
    #[JsonProperty('listId')]
    public ?string $listId;

    /**
     * @var ?string $listName
     */
    #[JsonProperty('listName')]
    public ?string $listName;

    /**
     * @var ?string $tagName
     */
    #[JsonProperty('tagName')]
    public ?string $tagName;

    /**
     * @var ?value-of<PreviewSequencesSubscribersResponseSequencesItemTriggerType> $type
     */
    #[JsonProperty('type')]
    public ?string $type;

    /**
     * @param array{
     *   listId?: ?string,
     *   listName?: ?string,
     *   tagName?: ?string,
     *   type?: ?value-of<PreviewSequencesSubscribersResponseSequencesItemTriggerType>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->listId = $values['listId'] ?? null;
        $this->listName = $values['listName'] ?? null;
        $this->tagName = $values['tagName'] ?? null;
        $this->type = $values['type'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
