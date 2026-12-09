<?php

namespace Sequenzy\Sequences\Requests;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Sequences\Types\GetDefinitionByIdSequencesRequestFormat;

class GetDefinitionByIdSequencesRequest extends JsonSerializableType
{
    /**
     * @var ?string $draftId Return an open sequence draft snapshot instead of the live sequence.
     */
    public ?string $draftId;

    /**
     * @var ?value-of<GetDefinitionByIdSequencesRequestFormat> $format raw returns the explicit format. A sequence that nesting cannot describe is returned in the explicit format either way.
     */
    public ?string $format;

    /**
     * @var ?bool $includeIds When true, includes each step's stable node ID on the returned definition so edits submitted to sequence drafts preserve step identities without writing generated keys.
     */
    public ?bool $includeIds;

    /**
     * @param array{
     *   draftId?: ?string,
     *   format?: ?value-of<GetDefinitionByIdSequencesRequestFormat>,
     *   includeIds?: ?bool,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->draftId = $values['draftId'] ?? null;
        $this->format = $values['format'] ?? null;
        $this->includeIds = $values['includeIds'] ?? null;
    }
}
