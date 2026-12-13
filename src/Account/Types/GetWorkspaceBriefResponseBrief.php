<?php

namespace Sequenzy\Account\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;

class GetWorkspaceBriefResponseBrief extends JsonSerializableType
{
    /**
     * @var ?GetWorkspaceBriefResponseBriefPermissions $permissions Effective key and workspace role permissions, independent of sender and workspace state.
     */
    #[JsonProperty('permissions')]
    public ?GetWorkspaceBriefResponseBriefPermissions $permissions;

    /**
     * @var ?GetWorkspaceBriefResponseBriefSending $sending
     */
    #[JsonProperty('sending')]
    public ?GetWorkspaceBriefResponseBriefSending $sending;

    /**
     * @param array{
     *   permissions?: ?GetWorkspaceBriefResponseBriefPermissions,
     *   sending?: ?GetWorkspaceBriefResponseBriefSending,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->permissions = $values['permissions'] ?? null;
        $this->sending = $values['sending'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
