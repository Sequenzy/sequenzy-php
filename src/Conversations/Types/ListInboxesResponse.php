<?php

namespace Sequenzy\Conversations\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Core\Types\ArrayType;
use Sequenzy\Types\Inbox;

class ListInboxesResponse extends JsonSerializableType
{
    /**
     * @var ?array<string> $domains
     */
    #[JsonProperty('domains'), ArrayType(['string'])]
    public ?array $domains;

    /**
     * @var ?array<Inbox> $inboxes
     */
    #[JsonProperty('inboxes'), ArrayType([Inbox::class])]
    public ?array $inboxes;

    /**
     * @var ?bool $success
     */
    #[JsonProperty('success')]
    public ?bool $success;

    /**
     * @param array{
     *   domains?: ?array<string>,
     *   inboxes?: ?array<Inbox>,
     *   success?: ?bool,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->domains = $values['domains'] ?? null;
        $this->inboxes = $values['inboxes'] ?? null;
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
