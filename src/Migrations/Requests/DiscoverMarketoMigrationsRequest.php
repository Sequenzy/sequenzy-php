<?php

namespace Sequenzy\Migrations\Requests;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;

class DiscoverMarketoMigrationsRequest extends JsonSerializableType
{
    /**
     * @var string $credential MUNCHKIN_ID|CLIENT_ID|CLIENT_SECRET with optional |WORKSPACE_ID,WORKSPACE_ID suffix for Email Designer. Omit the suffix for classic only.
     */
    #[JsonProperty('credential')]
    public string $credential;

    /**
     * @param array{
     *   credential: string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->credential = $values['credential'];
    }
}
