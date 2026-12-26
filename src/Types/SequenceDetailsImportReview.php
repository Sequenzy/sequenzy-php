<?php

namespace Sequenzy\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;

/**
 * Contacts whose sequence email waits for a short Sequenzy review. Only emails of new accounts are reviewed.
 */
class SequenceDetailsImportReview extends JsonSerializableType
{
    /**
     * @var int $declined The email was not approved. Changing the email starts a new review.
     */
    #[JsonProperty('declined')]
    public int $declined;

    /**
     * @var int $inReview Waiting for the review. They continue automatically once the email is approved.
     */
    #[JsonProperty('inReview')]
    public int $inReview;

    /**
     * @param array{
     *   declined: int,
     *   inReview: int,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->declined = $values['declined'];
        $this->inReview = $values['inReview'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
