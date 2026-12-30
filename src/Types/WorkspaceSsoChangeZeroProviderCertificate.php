<?php

namespace Sequenzy\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;

class WorkspaceSsoChangeZeroProviderCertificate extends JsonSerializableType
{
    /**
     * @var string $certificate One current PEM signing certificate.
     */
    #[JsonProperty('certificate')]
    public string $certificate;

    /**
     * @var string $entryPoint Public HTTPS sign-in URL with optional public tenant parameters. Omit fragments and reserved SAML binding fields.
     */
    #[JsonProperty('entryPoint')]
    public string $entryPoint;

    /**
     * @var string $issuer Provider entity ID.
     */
    #[JsonProperty('issuer')]
    public string $issuer;

    /**
     * @var value-of<WorkspaceSsoChangeZeroProviderCertificateProtocol> $protocol
     */
    #[JsonProperty('protocol')]
    public string $protocol;

    /**
     * @param array{
     *   certificate: string,
     *   entryPoint: string,
     *   issuer: string,
     *   protocol: value-of<WorkspaceSsoChangeZeroProviderCertificateProtocol>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->certificate = $values['certificate'];
        $this->entryPoint = $values['entryPoint'];
        $this->issuer = $values['issuer'];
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
