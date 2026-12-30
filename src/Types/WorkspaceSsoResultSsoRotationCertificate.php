<?php

namespace Sequenzy\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;
use DateTime;
use Sequenzy\Core\Types\Date;

class WorkspaceSsoResultSsoRotationCertificate extends JsonSerializableType
{
    /**
     * @var bool $current
     */
    #[JsonProperty('current')]
    public bool $current;

    /**
     * @var DateTime $expiresAt
     */
    #[JsonProperty('expiresAt'), Date(Date::TYPE_DATETIME)]
    public DateTime $expiresAt;

    /**
     * @var string $fingerprint SHA-256 fingerprint.
     */
    #[JsonProperty('fingerprint')]
    public string $fingerprint;

    /**
     * @param array{
     *   current: bool,
     *   expiresAt: DateTime,
     *   fingerprint: string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->current = $values['current'];
        $this->expiresAt = $values['expiresAt'];
        $this->fingerprint = $values['fingerprint'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
