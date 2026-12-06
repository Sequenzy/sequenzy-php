<?php

namespace Sequenzy\PublicArchive\Requests;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;

class UpdatePublicArchiveRequest extends JsonSerializableType
{
    /**
     * @var bool $enabled Turn the archive on or off.
     */
    #[JsonProperty('enabled')]
    public bool $enabled;

    /**
     * @param array{
     *   enabled: bool,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->enabled = $values['enabled'];
    }
}
