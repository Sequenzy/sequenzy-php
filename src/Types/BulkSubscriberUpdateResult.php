<?php

namespace Sequenzy\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;

class BulkSubscriberUpdateResult extends JsonSerializableType
{
    /**
     * @var ?string $email Normalized email address of the contact, when supplied or resolved.
     */
    #[JsonProperty('email')]
    public ?string $email;

    /**
     * @var ?string $error Present when outcome is not_found or failed.
     */
    #[JsonProperty('error')]
    public ?string $error;

    /**
     * @var ?string $externalId External ID of the contact, when supplied or resolved.
     */
    #[JsonProperty('externalId')]
    public ?string $externalId;

    /**
     * @var int $index Zero-based index matching the caller's subscribers array.
     */
    #[JsonProperty('index')]
    public int $index;

    /**
     * @var value-of<BulkSubscriberUpdateResultOutcome> $outcome Exact per-item outcome.
     */
    #[JsonProperty('outcome')]
    public string $outcome;

    /**
     * @var ?value-of<BulkSubscriberUpdateResultPreviousStatus> $previousStatus Contact status before this update (or current status when skipped or failed after matching).
     */
    #[JsonProperty('previousStatus')]
    public ?string $previousStatus;

    /**
     * @var ?value-of<BulkSubscriberUpdateResultReason> $reason Present when outcome is skipped because the contact's current status did not match onlyIfStatus.
     */
    #[JsonProperty('reason')]
    public ?string $reason;

    /**
     * @var ?value-of<BulkSubscriberUpdateResultStatus> $status Contact status after this update.
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @var ?string $subscriberId Sequenzy subscriber ID, when supplied or resolved.
     */
    #[JsonProperty('subscriberId')]
    public ?string $subscriberId;

    /**
     * @var bool $success True for updated, unchanged, and skipped; false for not_found and failed.
     */
    #[JsonProperty('success')]
    public bool $success;

    /**
     * @param array{
     *   index: int,
     *   outcome: value-of<BulkSubscriberUpdateResultOutcome>,
     *   success: bool,
     *   email?: ?string,
     *   error?: ?string,
     *   externalId?: ?string,
     *   previousStatus?: ?value-of<BulkSubscriberUpdateResultPreviousStatus>,
     *   reason?: ?value-of<BulkSubscriberUpdateResultReason>,
     *   status?: ?value-of<BulkSubscriberUpdateResultStatus>,
     *   subscriberId?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->email = $values['email'] ?? null;
        $this->error = $values['error'] ?? null;
        $this->externalId = $values['externalId'] ?? null;
        $this->index = $values['index'];
        $this->outcome = $values['outcome'];
        $this->previousStatus = $values['previousStatus'] ?? null;
        $this->reason = $values['reason'] ?? null;
        $this->status = $values['status'] ?? null;
        $this->subscriberId = $values['subscriberId'] ?? null;
        $this->success = $values['success'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
