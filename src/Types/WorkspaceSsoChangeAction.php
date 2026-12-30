<?php

namespace Sequenzy\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;

class WorkspaceSsoChangeAction extends JsonSerializableType
{
    /**
     * @var value-of<WorkspaceSsoChangeActionAction> $action Owner only. Require a tested provider or make it optional before removal. Promote a tested replacement or discard it with cancelRotation.
     */
    #[JsonProperty('action')]
    public string $action;

    /**
     * @var string $revision
     */
    #[JsonProperty('revision')]
    public string $revision;

    /**
     * @param array{
     *   action: value-of<WorkspaceSsoChangeActionAction>,
     *   revision: string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->action = $values['action'];
        $this->revision = $values['revision'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
