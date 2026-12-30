<?php

namespace Sequenzy\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;
use DateTime;
use Sequenzy\Core\Types\Date;

class WorkspaceSsoResultSsoRotation extends JsonSerializableType
{
    /**
     * @var ?WorkspaceSsoResultSsoRotationCertificate $certificate Null for OIDC.
     */
    #[JsonProperty('certificate')]
    public ?WorkspaceSsoResultSsoRotationCertificate $certificate;

    /**
     * @var ?DateTime $testedAt
     */
    #[JsonProperty('testedAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $testedAt;

    /**
     * @param array{
     *   certificate?: ?WorkspaceSsoResultSsoRotationCertificate,
     *   testedAt?: ?DateTime,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->certificate = $values['certificate'] ?? null;
        $this->testedAt = $values['testedAt'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
