<?php

namespace Sequenzy\Sequences\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Core\Types\ArrayType;

class ListVersionsSequencesResponse extends JsonSerializableType
{
    /**
     * @var ?int $currentVersionNumber
     */
    #[JsonProperty('currentVersionNumber')]
    public ?int $currentVersionNumber;

    /**
     * @var ?bool $success
     */
    #[JsonProperty('success')]
    public ?bool $success;

    /**
     * @var ?array<array<string, mixed>> $versions
     */
    #[JsonProperty('versions'), ArrayType([['string' => 'mixed']])]
    public ?array $versions;

    /**
     * @param array{
     *   currentVersionNumber?: ?int,
     *   success?: ?bool,
     *   versions?: ?array<array<string, mixed>>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->currentVersionNumber = $values['currentVersionNumber'] ?? null;
        $this->success = $values['success'] ?? null;
        $this->versions = $values['versions'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
