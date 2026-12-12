<?php

namespace Sequenzy\Sequences\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;

class GetInboundWebhookSequencesResponseConditionPreviewsItemResultsItem extends JsonSerializableType
{
    /**
     * @var ?bool $passed Null for incomplete or unavailable comparisons.
     */
    #[JsonProperty('passed')]
    public ?bool $passed;

    /**
     * @var string $path
     */
    #[JsonProperty('path')]
    public string $path;

    /**
     * @var bool $unavailable
     */
    #[JsonProperty('unavailable')]
    public bool $unavailable;

    /**
     * @var ?string $value Short display value, null if missing or unavailable.
     */
    #[JsonProperty('value')]
    public ?string $value;

    /**
     * @param array{
     *   path: string,
     *   unavailable: bool,
     *   passed?: ?bool,
     *   value?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->passed = $values['passed'] ?? null;
        $this->path = $values['path'];
        $this->unavailable = $values['unavailable'];
        $this->value = $values['value'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
