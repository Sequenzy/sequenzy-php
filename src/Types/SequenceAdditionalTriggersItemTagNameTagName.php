<?php

namespace Sequenzy\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;

class SequenceAdditionalTriggersItemTagNameTagName extends JsonSerializableType
{
    /**
     * @var string $tagName
     */
    #[JsonProperty('tagName')]
    public string $tagName;

    /**
     * @param array{
     *   tagName: string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->tagName = $values['tagName'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
