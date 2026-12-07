<?php

namespace Sequenzy\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Core\Types\ArrayType;

class BulkSubscriberUpdateResponse extends JsonSerializableType
{
    /**
     * @var int $failed Items that failed validation or processing.
     */
    #[JsonProperty('failed')]
    public int $failed;

    /**
     * @var int $notFound Items whose identifier did not match any existing contact in the workspace.
     */
    #[JsonProperty('notFound')]
    public int $notFound;

    /**
     * @var array<BulkSubscriberUpdateResult> $results One entry per submitted item in exact input order.
     */
    #[JsonProperty('results'), ArrayType([BulkSubscriberUpdateResult::class])]
    public array $results;

    /**
     * @var int $skipped Matched contacts skipped by onlyIfStatus.
     */
    #[JsonProperty('skipped')]
    public int $skipped;

    /**
     * @var bool $success
     */
    #[JsonProperty('success')]
    public bool $success;

    /**
     * @var int $total Total items submitted (equals results.length and updated + unchanged + skipped + notFound + failed).
     */
    #[JsonProperty('total')]
    public int $total;

    /**
     * @var bool $triggeredAutomations Whether automations were allowed to run for this batch.
     */
    #[JsonProperty('triggeredAutomations')]
    public bool $triggeredAutomations;

    /**
     * @var int $unchanged Matched contacts already in the requested state.
     */
    #[JsonProperty('unchanged')]
    public int $unchanged;

    /**
     * @var int $updated Contacts that were modified.
     */
    #[JsonProperty('updated')]
    public int $updated;

    /**
     * @param array{
     *   failed: int,
     *   notFound: int,
     *   results: array<BulkSubscriberUpdateResult>,
     *   skipped: int,
     *   success: bool,
     *   total: int,
     *   triggeredAutomations: bool,
     *   unchanged: int,
     *   updated: int,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->failed = $values['failed'];
        $this->notFound = $values['notFound'];
        $this->results = $values['results'];
        $this->skipped = $values['skipped'];
        $this->success = $values['success'];
        $this->total = $values['total'];
        $this->triggeredAutomations = $values['triggeredAutomations'];
        $this->unchanged = $values['unchanged'];
        $this->updated = $values['updated'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
