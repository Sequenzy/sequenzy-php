<?php

namespace Sequenzy\Sequences\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Core\Types\ArrayType;

class RestoreVersionSequencesResponse extends JsonSerializableType
{
    /**
     * @var ?value-of<RestoreVersionSequencesResponseMode> $mode
     */
    #[JsonProperty('mode')]
    public ?string $mode;

    /**
     * @var ?bool $success
     */
    #[JsonProperty('success')]
    public ?bool $success;

    /**
     * @var ?array<string, mixed> $version
     */
    #[JsonProperty('version'), ArrayType(['string' => 'mixed'])]
    public ?array $version;

    /**
     * @param array{
     *   mode?: ?value-of<RestoreVersionSequencesResponseMode>,
     *   success?: ?bool,
     *   version?: ?array<string, mixed>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->mode = $values['mode'] ?? null;
        $this->success = $values['success'] ?? null;
        $this->version = $values['version'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
