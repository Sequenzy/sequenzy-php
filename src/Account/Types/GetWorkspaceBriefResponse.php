<?php

namespace Sequenzy\Account\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Core\Types\ArrayType;

class GetWorkspaceBriefResponse extends JsonSerializableType
{
    /**
     * @var array<string, mixed> $brief
     */
    #[JsonProperty('brief'), ArrayType(['string' => 'mixed'])]
    public array $brief;

    /**
     * @var bool $success
     */
    #[JsonProperty('success')]
    public bool $success;

    /**
     * @param array{
     *   brief: array<string, mixed>,
     *   success: bool,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->brief = $values['brief'];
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
