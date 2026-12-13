<?php

namespace Sequenzy\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Core\Types\ArrayType;

class SequenceAdditionalTriggersItemTagNameTagNames extends JsonSerializableType
{
    /**
     * @var array<string> $tagNames
     */
    #[JsonProperty('tagNames'), ArrayType(['string'])]
    public array $tagNames;

    /**
     * @param array{
     *   tagNames: array<string>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->tagNames = $values['tagNames'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
