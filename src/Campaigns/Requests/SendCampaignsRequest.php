<?php

namespace Sequenzy\Campaigns\Requests;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Core\Types\ArrayType;

class SendCampaignsRequest extends JsonSerializableType
{
    /**
     * @var ?array<string> $listIds Shorthand list IDs to target. Mutually exclusive with targetLists.
     */
    #[JsonProperty('listIds'), ArrayType(['string'])]
    public ?array $listIds;

    /**
     * @var ?int $maxRecipients Optional cap on recipients (1-10,000,000), or null to clear a saved cap.
     */
    #[JsonProperty('maxRecipients')]
    public ?int $maxRecipients;

    /**
     * @var ?bool $sendTimeOptimization Deliver each recipient at their predicted best open hour within sendTimeWindowHours.
     */
    #[JsonProperty('sendTimeOptimization')]
    public ?bool $sendTimeOptimization;

    /**
     * @var ?int $sendTimeWindowHours STO delivery window in hours (1-24, default 12).
     */
    #[JsonProperty('sendTimeWindowHours')]
    public ?int $sendTimeWindowHours;

    /**
     * @var ?float $spreadOverHours Spread delivery linearly over 1-72 hours.
     */
    #[JsonProperty('spreadOverHours')]
    public ?float $spreadOverHours;

    /**
     * @var ?array<string, mixed> $targetLists Optional targeting object. Omit to reuse saved targeting or all active subscribers. Mutually exclusive with listIds. Filters take the operators listed on the `operator` property of the `FilterLeaf` schema.
     */
    #[JsonProperty('targetLists'), ArrayType(['string' => 'mixed'])]
    public ?array $targetLists;

    /**
     * @param array{
     *   listIds?: ?array<string>,
     *   maxRecipients?: ?int,
     *   sendTimeOptimization?: ?bool,
     *   sendTimeWindowHours?: ?int,
     *   spreadOverHours?: ?float,
     *   targetLists?: ?array<string, mixed>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->listIds = $values['listIds'] ?? null;
        $this->maxRecipients = $values['maxRecipients'] ?? null;
        $this->sendTimeOptimization = $values['sendTimeOptimization'] ?? null;
        $this->sendTimeWindowHours = $values['sendTimeWindowHours'] ?? null;
        $this->spreadOverHours = $values['spreadOverHours'] ?? null;
        $this->targetLists = $values['targetLists'] ?? null;
    }
}
