<?php

namespace Sequenzy\Team\Requests;

use Sequenzy\Core\Json\JsonSerializableType;

class GetWorkspaceSsoRequest extends JsonSerializableType
{
    /**
     * @var string $companyId Explicit target workspace.
     */
    public string $companyId;

    /**
     * @param array{
     *   companyId: string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->companyId = $values['companyId'];
    }
}
