<?php

namespace Sequenzy\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;
use DateTime;
use Sequenzy\Core\Types\Date;

class Inbox extends JsonSerializableType
{
    /**
     * @var string $address
     */
    #[JsonProperty('address')]
    public string $address;

    /**
     * @var DateTime $createdAt
     */
    #[JsonProperty('createdAt'), Date(Date::TYPE_DATETIME)]
    public DateTime $createdAt;

    /**
     * @var string $domain
     */
    #[JsonProperty('domain')]
    public string $domain;

    /**
     * @var string $id
     */
    #[JsonProperty('id')]
    public string $id;

    /**
     * @var value-of<InboxStatus> $status Pending while the inbox's receiving domain is not verified.
     */
    #[JsonProperty('status')]
    public string $status;

    /**
     * @param array{
     *   address: string,
     *   createdAt: DateTime,
     *   domain: string,
     *   id: string,
     *   status: value-of<InboxStatus>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->address = $values['address'];
        $this->createdAt = $values['createdAt'];
        $this->domain = $values['domain'];
        $this->id = $values['id'];
        $this->status = $values['status'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
