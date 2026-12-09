<?php

namespace Sequenzy\Sequences\Requests;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Core\Types\ArrayType;
use Sequenzy\Sequences\Types\UpdateDraftSequencesRequestFormat;

class UpdateDraftSequencesRequest extends JsonSerializableType
{
    /**
     * @var ?array<string, mixed> $definition
     */
    #[JsonProperty('definition'), ArrayType(['string' => 'mixed'])]
    public ?array $definition;

    /**
     * @var ?int $expectedDraftVersion
     */
    #[JsonProperty('expectedDraftVersion')]
    public ?int $expectedDraftVersion;

    /**
     * @var ?value-of<UpdateDraftSequencesRequestFormat> $format
     */
    #[JsonProperty('format')]
    public ?string $format;

    /**
     * @var ?bool $rebase
     */
    #[JsonProperty('rebase')]
    public ?bool $rebase;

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
     *   expectedDraftVersion?: ?int,
     *   format?: ?value-of<UpdateDraftSequencesRequestFormat>,
     *   rebase?: ?bool,
     *   summary?: ?string,
     *   title?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->definition = $values['definition'] ?? null;
        $this->expectedDraftVersion = $values['expectedDraftVersion'] ?? null;
        $this->format = $values['format'] ?? null;
        $this->rebase = $values['rebase'] ?? null;
        $this->summary = $values['summary'] ?? null;
        $this->title = $values['title'] ?? null;
    }
}
