<?php

namespace Sequenzy\Sequences\Requests;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Sequences\Types\GetDraftSequencesRequestFormat;

class GetDraftSequencesRequest extends JsonSerializableType
{
    /**
     * @var ?value-of<GetDraftSequencesRequestFormat> $format
     */
    public ?string $format;

    /**
     * @param array{
     *   format?: ?value-of<GetDraftSequencesRequestFormat>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->format = $values['format'] ?? null;
    }
}
