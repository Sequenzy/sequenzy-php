<?php

namespace Sequenzy\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;

class WorkspaceSsoResultSsoProviderClientAuth extends JsonSerializableType
{
    /**
     * @var ?value-of<WorkspaceSsoResultSsoProviderClientAuthClientAuth> $clientAuth Omitted for discovery.
     */
    #[JsonProperty('clientAuth')]
    public ?string $clientAuth;

    /**
     * @var string $clientId
     */
    #[JsonProperty('clientId')]
    public string $clientId;

    /**
     * @var string $issuer
     */
    #[JsonProperty('issuer')]
    public string $issuer;

    /**
     * @var value-of<WorkspaceSsoResultSsoProviderClientAuthProtocol> $protocol
     */
    #[JsonProperty('protocol')]
    public string $protocol;

    /**
     * @param array{
     *   clientId: string,
     *   issuer: string,
     *   protocol: value-of<WorkspaceSsoResultSsoProviderClientAuthProtocol>,
     *   clientAuth?: ?value-of<WorkspaceSsoResultSsoProviderClientAuthClientAuth>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->clientAuth = $values['clientAuth'] ?? null;
        $this->clientId = $values['clientId'];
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
