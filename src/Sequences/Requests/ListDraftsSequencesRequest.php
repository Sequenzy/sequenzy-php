<?php

namespace Sequenzy\Sequences\Requests;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Sequences\Types\ListDraftsSequencesRequestStatus;

class ListDraftsSequencesRequest extends JsonSerializableType
{
    /**
     * @var ?bool $includeDiscarded
     */
    public ?bool $includeDiscarded;

    /**
     * @var ?int $limit
     */
    public ?int $limit;

    /**
     * @var ?value-of<ListDraftsSequencesRequestStatus> $status
     */
    public ?string $status;

    /**
     * @param array{
     *   includeDiscarded?: ?bool,
     *   limit?: ?int,
     *   status?: ?value-of<ListDraftsSequencesRequestStatus>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->includeDiscarded = $values['includeDiscarded'] ?? null;
        $this->limit = $values['limit'] ?? null;
        $this->status = $values['status'] ?? null;
    }
}
