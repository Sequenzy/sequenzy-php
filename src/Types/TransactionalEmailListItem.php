<?php

namespace Sequenzy\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Traits\TransactionalEmail;
use Sequenzy\Core\Json\JsonProperty;
use DateTime;

class TransactionalEmailListItem extends JsonSerializableType
{
    use TransactionalEmail;

    /**
     * @var ?value-of<EmailPreset> $emailPreset
     */
    #[JsonProperty('emailPreset')]
    public ?string $emailPreset;

    /**
     * @var ?TransactionalEmailListItemStats $stats
     */
    #[JsonProperty('stats')]
    public ?TransactionalEmailListItemStats $stats;

    /**
     * @var ?bool $statsUnavailable Present and true when delivery metrics could not be read. Every value in `stats` is then 0 because it is unknown, and the list is sorted by creation date whatever `sort` asked for. Retry later.
     */
    #[JsonProperty('statsUnavailable')]
    public ?bool $statsUnavailable;

    /**
     * @var ?string $subject
     */
    #[JsonProperty('subject')]
    public ?string $subject;

    /**
     * @param array{
     *   createdAt?: ?DateTime,
     *   emailId?: ?string,
     *   enabled?: ?bool,
     *   id?: ?string,
     *   labels?: ?array<string>,
     *   managedBy?: ?value-of<TransactionalEmailManagedBy>,
     *   name?: ?string,
     *   slug?: ?string,
     *   updatedAt?: ?DateTime,
     *   emailPreset?: ?value-of<EmailPreset>,
     *   stats?: ?TransactionalEmailListItemStats,
     *   statsUnavailable?: ?bool,
     *   subject?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->createdAt = $values['createdAt'] ?? null;
        $this->emailId = $values['emailId'] ?? null;
        $this->enabled = $values['enabled'] ?? null;
        $this->id = $values['id'] ?? null;
        $this->labels = $values['labels'] ?? null;
        $this->managedBy = $values['managedBy'] ?? null;
        $this->name = $values['name'] ?? null;
        $this->slug = $values['slug'] ?? null;
        $this->updatedAt = $values['updatedAt'] ?? null;
        $this->emailPreset = $values['emailPreset'] ?? null;
        $this->stats = $values['stats'] ?? null;
        $this->statsUnavailable = $values['statsUnavailable'] ?? null;
        $this->subject = $values['subject'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
