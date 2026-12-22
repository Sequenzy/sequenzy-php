<?php

namespace Sequenzy\Websites\Requests;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;

class AddWebsitesRequest extends JsonSerializableType
{
    /**
     * @var string $domain Domain to add.
     */
    #[JsonProperty('domain')]
    public string $domain;

    /**
     * @var ?string $fromLocalPart Part before the @ of the sender created with the domain, such as nic for nic@mail.example.com. Letters, numbers, dots, dashes, underscores or plus signs; other values return 400. Defaults to the part before the @ of your default sender. Applies only when the domain is created.
     */
    #[JsonProperty('fromLocalPart')]
    public ?string $fromLocalPart;

    /**
     * @var ?string $fromName Display name of the sender created with the domain. Defaults to the name of your default sender. Applies only when the domain is created.
     */
    #[JsonProperty('fromName')]
    public ?string $fromName;

    /**
     * @var ?string $mailFromPrefix Return-path (MAIL FROM) subdomain label. Defaults to rp. New domains also get a second return path, usually <label>2 (rp2 by default); publish the returned names. One DNS label of 1 to 63 letters, numbers or hyphens; inbound is reserved. Applies only when the domain is created; re-adding an existing domain returns its stored records.
     */
    #[JsonProperty('mailFromPrefix')]
    public ?string $mailFromPrefix;

    /**
     * @var ?string $replyTo Reply address for emails sent from this domain. Omit to use the workspace default. An invalid address returns 400 and the domain is not added. Applies only when the domain is created; change it with PATCH /websites/{domain}.
     */
    #[JsonProperty('replyTo')]
    public ?string $replyTo;

    /**
     * @var ?string $replyToName Display name of replyTo. Requires replyTo. Defaults to the part before the @. An address already saved as a reply profile keeps its saved name.
     */
    #[JsonProperty('replyToName')]
    public ?string $replyToName;

    /**
     * @var ?bool $separateTracking When true, creates a dedicated tracking domain for this sending domain even if another sending domain on the same root already has one.
     */
    #[JsonProperty('separateTracking')]
    public ?bool $separateTracking;

    /**
     * @var ?string $trackingPrefix Label of the tracking domain created under the sending domain (<label>.<domain>, or <label>.<root> when it equals mailFromPrefix). Defaults to links. Domains on the same root reuse an existing same-root tracking domain unless separateTracking is true; domains on a new root get their own tracking domain automatically (unless the workspace requires custom tracking and already has a verified default). When the hostname is taken, the label followed by 2 to 5 is tried (for example links2); when none is free, the domain is added without a tracking domain. A label that would land on the bounce hostname returns 400. Change tracking domains later with PUT /tracking-domain.
     */
    #[JsonProperty('trackingPrefix')]
    public ?string $trackingPrefix;

    /**
     * @param array{
     *   domain: string,
     *   fromLocalPart?: ?string,
     *   fromName?: ?string,
     *   mailFromPrefix?: ?string,
     *   replyTo?: ?string,
     *   replyToName?: ?string,
     *   separateTracking?: ?bool,
     *   trackingPrefix?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->domain = $values['domain'];
        $this->fromLocalPart = $values['fromLocalPart'] ?? null;
        $this->fromName = $values['fromName'] ?? null;
        $this->mailFromPrefix = $values['mailFromPrefix'] ?? null;
        $this->replyTo = $values['replyTo'] ?? null;
        $this->replyToName = $values['replyToName'] ?? null;
        $this->separateTracking = $values['separateTracking'] ?? null;
        $this->trackingPrefix = $values['trackingPrefix'] ?? null;
    }
}
