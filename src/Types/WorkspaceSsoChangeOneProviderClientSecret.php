<?php

namespace Sequenzy\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;

class WorkspaceSsoChangeOneProviderClientSecret extends JsonSerializableType
{
    /**
     * @var string $clientSecret
     */
    #[JsonProperty('clientSecret')]
    public string $clientSecret;

    /**
     * @var value-of<WorkspaceSsoChangeOneProviderClientSecretProtocol> $protocol
     */
    #[JsonProperty('protocol')]
    public string $protocol;

    /**
     * @param array{
     *   clientSecret: string,
     *   protocol: value-of<WorkspaceSsoChangeOneProviderClientSecretProtocol>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->clientSecret = $values['clientSecret'];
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
