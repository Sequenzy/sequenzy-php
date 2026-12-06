<?php

namespace Sequenzy\Traits;

use Sequenzy\Types\TrackingDomainCnameRecord;
use DateTime;
use Sequenzy\Types\TrackingDomainStatus;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Core\Types\Date;

/**
 * The company tracking domain. Every sending domain uses it for tracked links and opens. It never gates sending; until it verifies, or when it is broken or removed, links use the shared Sequenzy tracking domain.
 *
 * @property bool $active
 * @property TrackingDomainCnameRecord $cnameRecord
 * @property string $domain
 * @property ?string $error
 * @property bool $everVerified
 * @property ?DateTime $lastCheckedAt
 * @property ?string $sslStatus
 * @property value-of<TrackingDomainStatus> $status
 * @property ?DateTime $verifiedAt
 */
trait TrackingDomain
{
    /**
     * @var bool $active True when the custom domain is verified and used for new emails. A shared routing override leaves the verification status intact and sets active to false.
     */
    #[JsonProperty('active')]
    public bool $active;

    /**
     * @var TrackingDomainCnameRecord $cnameRecord The DNS record to publish.
     */
    #[JsonProperty('cnameRecord')]
    public TrackingDomainCnameRecord $cnameRecord;

    /**
     * @var string $domain Tracking hostname, for example links.example.com.
     */
    #[JsonProperty('domain')]
    public string $domain;

    /**
     * @var ?string $error Latest verification problem, if any.
     */
    #[JsonProperty('error')]
    public ?string $error;

    /**
     * @var bool $everVerified True once this hostname has verified. A failed domain that was verified before is broken rather than unfinished.
     */
    #[JsonProperty('everVerified')]
    public bool $everVerified;

    /**
     * @var ?DateTime $lastCheckedAt
     */
    #[JsonProperty('lastCheckedAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $lastCheckedAt;

    /**
     * @var ?string $sslStatus
     */
    #[JsonProperty('sslStatus')]
    public ?string $sslStatus;

    /**
     * @var value-of<TrackingDomainStatus> $status Verification status of the CNAME and HTTPS certificate. not_started until the DNS setup is confirmed or checked.
     */
    #[JsonProperty('status')]
    public string $status;

    /**
     * @var ?DateTime $verifiedAt
     */
    #[JsonProperty('verifiedAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $verifiedAt;
}
