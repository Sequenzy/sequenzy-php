<?php

namespace Sequenzy\Sequences\Requests;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;

class DuplicateSequencesRequest extends JsonSerializableType
{
    /**
     * @var ?string $name Optional name for the copy. Defaults to the original name plus " (Copy)" in the same workspace, or the original name when duplicating to another workspace.
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var ?string $targetCompanyId Optional target workspace/company ID to duplicate the sequence into as a draft. Requires a personal account API key with edit access to both workspaces.
     */
    #[JsonProperty('targetCompanyId')]
    public ?string $targetCompanyId;

    /**
     * @param array{
     *   name?: ?string,
     *   targetCompanyId?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->name = $values['name'] ?? null;
        $this->targetCompanyId = $values['targetCompanyId'] ?? null;
    }
}
