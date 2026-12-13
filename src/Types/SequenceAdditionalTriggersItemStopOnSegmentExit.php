<?php

namespace Sequenzy\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;

class SequenceAdditionalTriggersItemStopOnSegmentExit extends JsonSerializableType
{
    /**
     * @var string $segmentId
     */
    #[JsonProperty('segmentId')]
    public string $segmentId;

    /**
     * @var ?string $segmentName
     */
    #[JsonProperty('segmentName')]
    public ?string $segmentName;

    /**
     * @var ?bool $stopOnSegmentExit
     */
    #[JsonProperty('stopOnSegmentExit')]
    public ?bool $stopOnSegmentExit;

    /**
     * @var value-of<SequenceAdditionalTriggersItemStopOnSegmentExitTriggerType> $triggerType
     */
    #[JsonProperty('triggerType')]
    public string $triggerType;

    /**
     * @param array{
     *   segmentId: string,
     *   triggerType: value-of<SequenceAdditionalTriggersItemStopOnSegmentExitTriggerType>,
     *   segmentName?: ?string,
     *   stopOnSegmentExit?: ?bool,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->segmentId = $values['segmentId'];
        $this->segmentName = $values['segmentName'] ?? null;
        $this->stopOnSegmentExit = $values['stopOnSegmentExit'] ?? null;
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
