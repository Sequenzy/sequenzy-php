<?php

namespace Sequenzy\Push\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;

class GetPushSettingsResponse extends JsonSerializableType
{
    /**
     * @var ?string $companyId Workspace ID these push settings belong to.
     */
    #[JsonProperty('companyId')]
    public ?string $companyId;

    /**
     * @var ?string $message
     */
    #[JsonProperty('message')]
    public ?string $message;

    /**
     * @var ?GetPushSettingsResponsePush $push
     */
    #[JsonProperty('push')]
    public ?GetPushSettingsResponsePush $push;

    /**
     * @var ?bool $success
     */
    #[JsonProperty('success')]
    public ?bool $success;

    /**
     * @param array{
     *   companyId?: ?string,
     *   message?: ?string,
     *   push?: ?GetPushSettingsResponsePush,
     *   success?: ?bool,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->companyId = $values['companyId'] ?? null;
        $this->message = $values['message'] ?? null;
        $this->push = $values['push'] ?? null;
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
