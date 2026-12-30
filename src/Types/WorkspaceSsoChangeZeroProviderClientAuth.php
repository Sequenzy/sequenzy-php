<?php

namespace Sequenzy\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;

class WorkspaceSsoChangeZeroProviderClientAuth extends JsonSerializableType
{
    /**
     * @var ?value-of<WorkspaceSsoChangeZeroProviderClientAuthClientAuth> $clientAuth Omit to prefer POST when advertised and otherwise use Basic if supported or unspecified.
     */
    #[JsonProperty('clientAuth')]
    public ?string $clientAuth;

    /**
     * @var string $clientId
     */
    #[JsonProperty('clientId')]
    public string $clientId;

    /**
     * @var string $clientSecret
     */
    #[JsonProperty('clientSecret')]
    public string $clientSecret;

    /**
     * @var string $issuer Public HTTPS issuer without query or fragment.
     */
    #[JsonProperty('issuer')]
    public string $issuer;

    /**
     * @var value-of<WorkspaceSsoChangeZeroProviderClientAuthProtocol> $protocol
     */
    #[JsonProperty('protocol')]
    public string $protocol;

    /**
     * @param array{
     *   clientId: string,
     *   clientSecret: string,
     *   issuer: string,
     *   protocol: value-of<WorkspaceSsoChangeZeroProviderClientAuthProtocol>,
     *   clientAuth?: ?value-of<WorkspaceSsoChangeZeroProviderClientAuthClientAuth>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->clientAuth = $values['clientAuth'] ?? null;
        $this->clientId = $values['clientId'];
        $this->clientSecret = $values['clientSecret'];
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
