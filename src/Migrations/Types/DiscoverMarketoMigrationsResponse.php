<?php

namespace Sequenzy\Migrations\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;

class DiscoverMarketoMigrationsResponse extends JsonSerializableType
{
    /**
     * @var DiscoverMarketoMigrationsResponseData $data
     */
    #[JsonProperty('data')]
    public DiscoverMarketoMigrationsResponseData $data;

    /**
     * @var bool $success
     */
    #[JsonProperty('success')]
    public bool $success;

    /**
     * @param array{
     *   data: DiscoverMarketoMigrationsResponseData,
     *   success: bool,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->data = $values['data'];
        $this->success = $values['success'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
