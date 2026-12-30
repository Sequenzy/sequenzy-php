<?php

namespace Sequenzy\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;

class WorkspaceSsoResult extends JsonSerializableType
{
    /**
     * @var WorkspaceSsoResultSso $sso
     */
    #[JsonProperty('sso')]
    public WorkspaceSsoResultSso $sso;

    /**
     * @var bool $success
     */
    #[JsonProperty('success')]
    public bool $success;

    /**
     * @param array{
     *   sso: WorkspaceSsoResultSso,
     *   success: bool,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->sso = $values['sso'];
        $this->success = $values['success'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
