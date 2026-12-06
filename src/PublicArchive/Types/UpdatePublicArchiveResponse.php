<?php

namespace Sequenzy\PublicArchive\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Types\PublicArchive;
use Sequenzy\Core\Json\JsonProperty;

class UpdatePublicArchiveResponse extends JsonSerializableType
{
    /**
     * @var ?PublicArchive $publicArchive
     */
    #[JsonProperty('publicArchive')]
    public ?PublicArchive $publicArchive;

    /**
     * @var ?bool $success
     */
    #[JsonProperty('success')]
    public ?bool $success;

    /**
     * @param array{
     *   publicArchive?: ?PublicArchive,
     *   success?: ?bool,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->publicArchive = $values['publicArchive'] ?? null;
        $this->success = $values['success'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
