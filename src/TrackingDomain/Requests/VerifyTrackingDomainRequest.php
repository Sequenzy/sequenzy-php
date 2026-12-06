<?php

namespace Sequenzy\TrackingDomain\Requests;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;

class VerifyTrackingDomainRequest extends JsonSerializableType
{
    /**
     * @var ?string $domain Optional tracking hostname to verify directly.
     */
    public ?string $domain;

    /**
     * @var ?string $sendingDomain Optional configured sending domain hostname whose tracking domain to verify.
     */
    public ?string $sendingDomain;

    /**
     * @var ?string $verifyTrackingDomainRequestDomain Optional tracking hostname to verify directly.
     */
    #[JsonProperty('domain')]
    public ?string $verifyTrackingDomainRequestDomain;

    /**
     * @var ?string $verifyTrackingDomainRequestSendingDomain Optional configured sending domain hostname whose tracking domain to verify.
     */
    #[JsonProperty('sendingDomain')]
    public ?string $verifyTrackingDomainRequestSendingDomain;

    /**
     * @param array{
     *   domain?: ?string,
     *   sendingDomain?: ?string,
     *   verifyTrackingDomainRequestDomain?: ?string,
     *   verifyTrackingDomainRequestSendingDomain?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->domain = $values['domain'] ?? null;
        $this->sendingDomain = $values['sendingDomain'] ?? null;
        $this->verifyTrackingDomainRequestDomain = $values['verifyTrackingDomainRequestDomain'] ?? null;
        $this->verifyTrackingDomainRequestSendingDomain = $values['verifyTrackingDomainRequestSendingDomain'] ?? null;
    }
}
