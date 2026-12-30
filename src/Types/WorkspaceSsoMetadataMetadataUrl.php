<?php

namespace Sequenzy\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;

class WorkspaceSsoMetadataMetadataUrl extends JsonSerializableType
{
    /**
     * @var string $metadataUrl
     */
    #[JsonProperty('metadataUrl')]
    public string $metadataUrl;

    /**
     * @var value-of<WorkspaceSsoMetadataMetadataUrlProtocol> $protocol
     */
    #[JsonProperty('protocol')]
    public string $protocol;

    /**
     * @param array{
     *   metadataUrl: string,
     *   protocol: value-of<WorkspaceSsoMetadataMetadataUrlProtocol>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->metadataUrl = $values['metadataUrl'];
        $this->protocol = $values['protocol'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
