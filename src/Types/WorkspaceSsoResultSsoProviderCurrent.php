<?php

namespace Sequenzy\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;
use DateTime;
use Sequenzy\Core\Types\Date;

class WorkspaceSsoResultSsoProviderCurrent extends JsonSerializableType
{
    /**
     * @var bool $current Within the certificate validity period.
     */
    #[JsonProperty('current')]
    public bool $current;

    /**
     * @var string $entryPoint
     */
    #[JsonProperty('entryPoint')]
    public string $entryPoint;

    /**
     * @var DateTime $expiresAt Expiry of the signing certificate.
     */
    #[JsonProperty('expiresAt'), Date(Date::TYPE_DATETIME)]
    public DateTime $expiresAt;

    /**
     * @var string $fingerprint SHA-256 fingerprint.
     */
    #[JsonProperty('fingerprint')]
    public string $fingerprint;

    /**
     * @var string $issuer
     */
    #[JsonProperty('issuer')]
    public string $issuer;

    /**
     * @var value-of<WorkspaceSsoResultSsoProviderCurrentProtocol> $protocol
     */
    #[JsonProperty('protocol')]
    public string $protocol;

    /**
     * @param array{
     *   current: bool,
     *   entryPoint: string,
     *   expiresAt: DateTime,
     *   fingerprint: string,
     *   issuer: string,
     *   protocol: value-of<WorkspaceSsoResultSsoProviderCurrentProtocol>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->current = $values['current'];
        $this->entryPoint = $values['entryPoint'];
        $this->expiresAt = $values['expiresAt'];
        $this->fingerprint = $values['fingerprint'];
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
