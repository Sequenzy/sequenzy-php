<?php

namespace Sequenzy\Sequences\Requests;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Core\Types\ArrayType;
use Sequenzy\Sequences\Types\CreateDraftSequencesRequestFormat;

class CreateDraftSequencesRequest extends JsonSerializableType
{
    /**
     * @var ?array<string, mixed> $definition
     */
    #[JsonProperty('definition'), ArrayType(['string' => 'mixed'])]
    public ?array $definition;

    /**
     * @var ?value-of<CreateDraftSequencesRequestFormat> $format
     */
    #[JsonProperty('format')]
    public ?string $format;

    /**
     * @var ?bool $fromLive
     */
    #[JsonProperty('fromLive')]
    public ?bool $fromLive;

    /**
     * @var ?string $summary
     */
    #[JsonProperty('summary')]
    public ?string $summary;

    /**
     * @var ?string $title
     */
    #[JsonProperty('title')]
    public ?string $title;

    /**
     * @param array{
     *   definition?: ?array<string, mixed>,
     *   format?: ?value-of<CreateDraftSequencesRequestFormat>,
     *   fromLive?: ?bool,
     *   summary?: ?string,
     *   title?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->definition = $values['definition'] ?? null;
        $this->format = $values['format'] ?? null;
        $this->fromLive = $values['fromLive'] ?? null;
        $this->summary = $values['summary'] ?? null;
        $this->title = $values['title'] ?? null;
    }
}
