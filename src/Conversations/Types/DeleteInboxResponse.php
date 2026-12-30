<?php

namespace Sequenzy\Conversations\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Types\Inbox;
use Sequenzy\Core\Json\JsonProperty;

class DeleteInboxResponse extends JsonSerializableType
{
    /**
     * @var ?Inbox $inbox
     */
    #[JsonProperty('inbox')]
    public ?Inbox $inbox;

    /**
     * @var ?bool $success
     */
    #[JsonProperty('success')]
    public ?bool $success;

    /**
     * @param array{
     *   inbox?: ?Inbox,
     *   success?: ?bool,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->inbox = $values['inbox'] ?? null;
        $this->success = $values['success'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
