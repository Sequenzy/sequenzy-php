<?php

namespace Sequenzy\Subscribers\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;

class PreviewSequencesSubscribersResponseSequencesItem extends JsonSerializableType
{
    /**
     * @var ?string $id
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?string $name
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var ?PreviewSequencesSubscribersResponseSequencesItemTrigger $trigger
     */
    #[JsonProperty('trigger')]
    public ?PreviewSequencesSubscribersResponseSequencesItemTrigger $trigger;

    /**
     * @param array{
     *   id?: ?string,
     *   name?: ?string,
     *   trigger?: ?PreviewSequencesSubscribersResponseSequencesItemTrigger,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->name = $values['name'] ?? null;
        $this->trigger = $values['trigger'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
