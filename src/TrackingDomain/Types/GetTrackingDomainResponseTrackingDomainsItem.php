<?php

namespace Sequenzy\TrackingDomain\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Traits\TrackingDomain;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Types\TrackingDomainCnameRecord;
use Sequenzy\Types\TrackingDomainStatus;
use DateTime;

class GetTrackingDomainResponseTrackingDomainsItem extends JsonSerializableType
{
    use TrackingDomain;

    /**
     * @var ?string $id
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?bool $isDefault
     */
    #[JsonProperty('isDefault')]
    public ?bool $isDefault;

    /**
     * @param array{
     *   active: bool,
     *   cnameRecord: TrackingDomainCnameRecord,
     *   domain: string,
     *   everVerified: bool,
     *   status: value-of<TrackingDomainStatus>,
     *   error?: ?string,
     *   lastCheckedAt?: ?DateTime,
     *   sslStatus?: ?string,
     *   verifiedAt?: ?DateTime,
     *   id?: ?string,
     *   isDefault?: ?bool,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->active = $values['active'];
        $this->cnameRecord = $values['cnameRecord'];
        $this->domain = $values['domain'];
        $this->error = $values['error'] ?? null;
        $this->everVerified = $values['everVerified'];
        $this->lastCheckedAt = $values['lastCheckedAt'] ?? null;
        $this->sslStatus = $values['sslStatus'] ?? null;
        $this->status = $values['status'];
        $this->verifiedAt = $values['verifiedAt'] ?? null;
        $this->id = $values['id'] ?? null;
        $this->isDefault = $values['isDefault'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
