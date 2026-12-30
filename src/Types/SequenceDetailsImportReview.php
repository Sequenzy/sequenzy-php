<?php

namespace Sequenzy\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;

/**
 * Contacts waiting at a sequence email on a new account. Individual signups can continue while imported contacts wait for review.
 */
class SequenceDetailsImportReview extends JsonSerializableType
{
    /**
     * @var int $declined This version of the email was rejected for everyone, including individual signups. Changing it lets eligible contacts continue and may start another review.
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
