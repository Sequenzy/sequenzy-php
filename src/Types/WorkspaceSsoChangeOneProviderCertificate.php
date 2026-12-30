<?php

namespace Sequenzy\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;

class WorkspaceSsoChangeOneProviderCertificate extends JsonSerializableType
{
    /**
     * @var string $certificate New unexpired public signing certificate in PEM format.
     */
    #[JsonProperty('certificate')]
    public string $certificate;

    /**
     * @var value-of<WorkspaceSsoChangeOneProviderCertificateProtocol> $protocol
     */
    #[JsonProperty('protocol')]
    public string $protocol;

    /**
     * @param array{
     *   certificate: string,
     *   protocol: value-of<WorkspaceSsoChangeOneProviderCertificateProtocol>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->certificate = $values['certificate'];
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
