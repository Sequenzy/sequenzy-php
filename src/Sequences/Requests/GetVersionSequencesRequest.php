<?php

namespace Sequenzy\Sequences\Requests;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Sequences\Types\GetVersionSequencesRequestFormat;

class GetVersionSequencesRequest extends JsonSerializableType
{
    /**
     * @var ?value-of<GetVersionSequencesRequestFormat> $format
     */
    public ?string $format;

    /**
     * @param array{
     *   format?: ?value-of<GetVersionSequencesRequestFormat>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->format = $values['format'] ?? null;
    }
}
