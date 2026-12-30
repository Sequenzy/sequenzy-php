<?php

namespace Sequenzy\Conversations\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Types\Inbox;

class CreateInboxResponse extends JsonSerializableType
{
    /**
     * @var ?bool $created False when the company already had this inbox.
     */
    #[JsonProperty('created')]
    public ?bool $created;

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
     *   created?: ?bool,
     *   inbox?: ?Inbox,
     *   success?: ?bool,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->created = $values['created'] ?? null;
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
