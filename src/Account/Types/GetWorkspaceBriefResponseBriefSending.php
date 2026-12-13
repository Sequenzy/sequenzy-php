<?php

namespace Sequenzy\Account\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;

class GetWorkspaceBriefResponseBriefSending extends JsonSerializableType
{
    /**
     * @var ?GetWorkspaceBriefResponseBriefSendingSender $sender Sender chosen for a new campaign when you omit the sender.
     */
    #[JsonProperty('sender')]
    public ?GetWorkspaceBriefResponseBriefSendingSender $sender;

    /**
     * @var ?value-of<GetWorkspaceBriefResponseBriefSendingStatus> $status Workspace sending state, independent of sender readiness and permissions.
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @param array{
     *   sender?: ?GetWorkspaceBriefResponseBriefSendingSender,
     *   status?: ?value-of<GetWorkspaceBriefResponseBriefSendingStatus>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->sender = $values['sender'] ?? null;
        $this->status = $values['status'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
