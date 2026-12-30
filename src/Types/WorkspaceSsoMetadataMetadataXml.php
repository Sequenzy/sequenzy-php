<?php

namespace Sequenzy\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;

class WorkspaceSsoMetadataMetadataXml extends JsonSerializableType
{
    /**
     * @var string $metadataXml
     */
    #[JsonProperty('metadataXml')]
    public string $metadataXml;

    /**
     * @var value-of<WorkspaceSsoMetadataMetadataXmlProtocol> $protocol
     */
    #[JsonProperty('protocol')]
    public string $protocol;

    /**
     * @param array{
     *   metadataXml: string,
     *   protocol: value-of<WorkspaceSsoMetadataMetadataXmlProtocol>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->metadataXml = $values['metadataXml'];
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
