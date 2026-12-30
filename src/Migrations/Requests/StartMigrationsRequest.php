<?php

namespace Sequenzy\Migrations\Requests;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Core\Types\ArrayType;
use DateTime;
use Sequenzy\Core\Types\Date;

class StartMigrationsRequest extends JsonSerializableType
{
    /**
     * @var ?array<string> $resourceIds
     */
    #[JsonProperty('resourceIds'), ArrayType(['string'])]
    public ?array $resourceIds;

    /**
     * @var ?array<string, array<string, mixed>> $resourceOptions For Marketo, use selectedIds arrays of previewed child IDs keyed only by selected groups. Omit to select all previewed children. Include every list and field used by your automations. People always includes suppressions.
     */
    #[JsonProperty('resourceOptions'), ArrayType(['string' => ['string' => 'mixed']])]
    public ?array $resourceOptions;

    /**
     * @var ?DateTime $reviewedAt Required for Marketo. Use updatedAt of the reviewed run. Refresh and review again on mismatch. Starting with reviewedAt requires an approved plan or explicit resourceIds.
     */
    #[JsonProperty('reviewedAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $reviewedAt;

    /**
     * @param array{
     *   resourceIds?: ?array<string>,
     *   resourceOptions?: ?array<string, array<string, mixed>>,
     *   reviewedAt?: ?DateTime,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->resourceIds = $values['resourceIds'] ?? null;
        $this->resourceOptions = $values['resourceOptions'] ?? null;
        $this->reviewedAt = $values['reviewedAt'] ?? null;
    }
}
