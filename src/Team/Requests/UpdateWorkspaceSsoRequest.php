<?php

namespace Sequenzy\Team\Requests;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Types\WorkspaceSsoChangeZero;
use Sequenzy\Types\WorkspaceSsoChangeOne;
use Sequenzy\Types\WorkspaceSsoChangeAction;

class UpdateWorkspaceSsoRequest extends JsonSerializableType
{
    /**
     * @var string $companyId Explicit target workspace.
     */
    public string $companyId;

    /**
     * @var (
     *    WorkspaceSsoChangeZero
     *   |WorkspaceSsoChangeOne
     *   |WorkspaceSsoChangeAction
     * ) $body
     */
    public WorkspaceSsoChangeZero|WorkspaceSsoChangeOne|WorkspaceSsoChangeAction $body;

    /**
     * @param array{
     *   companyId: string,
     *   body: (
     *    WorkspaceSsoChangeZero
     *   |WorkspaceSsoChangeOne
     *   |WorkspaceSsoChangeAction
     * ),
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->companyId = $values['companyId'];
        $this->body = $values['body'];
    }
}
