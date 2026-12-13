<?php

namespace Sequenzy\Account\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;

class GetWorkspaceBriefResponse extends JsonSerializableType
{
    /**
     * @var GetWorkspaceBriefResponseBrief $brief
     */
    #[JsonProperty('brief')]
    public GetWorkspaceBriefResponseBrief $brief;

    /**
     * @var bool $success
     */
    #[JsonProperty('success')]
    public bool $success;

    /**
     * @param array{
     *   brief: GetWorkspaceBriefResponseBrief,
     *   success: bool,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->brief = $values['brief'];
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
