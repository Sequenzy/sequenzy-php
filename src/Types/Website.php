<?php

namespace Sequenzy\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;
use DateTime;
use Sequenzy\Core\Types\Date;
use Sequenzy\Core\Types\ArrayType;

class Website extends JsonSerializableType
{
    /**
     * @var ?WebsiteBounceRecords $bounceRecords How the bounce subdomain is published. With style cname (domains added since the single CNAME shipped), publish cnameRecord instead of the spf.record and mailFrom.mxRecord records, which verification keeps checking through the CNAME. With style mx_txt (domains added earlier), publish those two records. The style is set when the domain is added.
     */
    #[JsonProperty('bounceRecords')]
    public ?WebsiteBounceRecords $bounceRecords;

    /**
     * @var ?DateTime $createdAt
     */
    #[JsonProperty('createdAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $createdAt;

    /**
     * @var ?array<string, mixed> $dkim Normalized DKIM type, status, and diagnostics.
     */
    #[JsonProperty('dkim'), ArrayType(['string' => 'mixed'])]
    public ?array $dkim;

    /**
     * @var ?WebsiteDnsRecords $dnsRecords The DNS records and their per-record verification status. Publish every entry of records; the other fields hold the same records in older, per-record shapes and stay for compatibility. Receiving mail is set up separately with receiving domains (/receiving-domains); the inbound* fields some older domains still return are deprecated. GET returns stored results; POST verify performs a fresh check.
     */
    #[JsonProperty('dnsRecords')]
    public ?WebsiteDnsRecords $dnsRecords;

    /**
     * @var ?WebsiteDnsUpgrade $dnsUpgrade Upgrade of this domain to the current per-domain CNAME record set, without removing the domain. available: a verified domain on the previous record set, including an older SES-only domain that has a working DMARC record; start it with POST /websites/{domain}/dns-upgrade. in_progress: publish records next to your current records, which keep working until the switch; about an hour after every required record is visible on public DNS, the domain switches by itself. completed: shown for 30 days after the switch; delete oldRecords after deleteOldRecordsAfter. unavailable: everything else (already on the current records, not verified, verification paused, an older SES-only domain without a working DMARC record, a domain in the middle of an earlier records migration, a Sequenzy-managed domain, or a domain the upgrade has not been offered to yet).
     */
    #[JsonProperty('dnsUpgrade')]
    public ?WebsiteDnsUpgrade $dnsUpgrade;

    /**
     * @var ?bool $dnsVerified Whether the customer DNS records are verified.
     */
    #[JsonProperty('dnsVerified')]
    public ?bool $dnsVerified;

    /**
     * @var ?string $domain
     */
    #[JsonProperty('domain')]
    public ?string $domain;

    /**
     * @var ?string $id
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?DateTime $lastVerifiedAt
     */
    #[JsonProperty('lastVerifiedAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $lastVerifiedAt;

    /**
     * @var ?array<string, mixed> $mailFrom Normalized custom MAIL FROM MX status and diagnostics.
     */
    #[JsonProperty('mailFrom'), ArrayType(['string' => 'mixed'])]
    public ?array $mailFrom;

    /**
     * @var ?string $message Creation or setup summary when returned by a mutating operation.
     */
    #[JsonProperty('message')]
    public ?string $message;

    /**
     * @var ?DateTime $nextVerificationAt
     */
    #[JsonProperty('nextVerificationAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $nextVerificationAt;

    /**
     * @var ?WebsiteReadiness $readiness Customer-facing sending readiness. When readyToSend is false, reason says why; dns_* reasons describe your DNS records, while activation reasons resolve on Sequenzy's side.
     */
    #[JsonProperty('readiness')]
    public ?WebsiteReadiness $readiness;

    /**
     * @var ?bool $readyToSend Whether the domain is fully ready to send (DNS verified and activation finished).
     */
    #[JsonProperty('readyToSend')]
    public ?bool $readyToSend;

    /**
     * @var ?WebsiteReplyTo $replyTo The domain's own reply address, used when an email from this domain has no Reply-To of its own. Null when the domain uses the workspace default. Set it with PATCH /websites/{domain}.
     */
    #[JsonProperty('replyTo')]
    public ?WebsiteReplyTo $replyTo;

    /**
     * @var ?array<string, mixed> $spf Normalized SPF status, expected record, and diagnostics.
     */
    #[JsonProperty('spf'), ArrayType(['string' => 'mixed'])]
    public ?array $spf;

    /**
     * @var ?value-of<WebsiteStatus> $status Stored DNS verification status. A new domain starts as pending and is checked automatically; not_started appears only on domains added before that. This does not imply that a sending transport is ready.
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @var ?WebsiteTracking $tracking Link tracking for this domain. Every sending domain uses the company tracking domain, which never gates verification or sending; until it verifies, links use the shared Sequenzy tracking domain. Manage it with the Tracking Domain endpoints.
     */
    #[JsonProperty('tracking')]
    public ?WebsiteTracking $tracking;

    /**
     * @param array{
     *   bounceRecords?: ?WebsiteBounceRecords,
     *   createdAt?: ?DateTime,
     *   dkim?: ?array<string, mixed>,
     *   dnsRecords?: ?WebsiteDnsRecords,
     *   dnsUpgrade?: ?WebsiteDnsUpgrade,
     *   dnsVerified?: ?bool,
     *   domain?: ?string,
     *   id?: ?string,
     *   lastVerifiedAt?: ?DateTime,
     *   mailFrom?: ?array<string, mixed>,
     *   message?: ?string,
     *   nextVerificationAt?: ?DateTime,
     *   readiness?: ?WebsiteReadiness,
     *   readyToSend?: ?bool,
     *   replyTo?: ?WebsiteReplyTo,
     *   spf?: ?array<string, mixed>,
     *   status?: ?value-of<WebsiteStatus>,
     *   tracking?: ?WebsiteTracking,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->bounceRecords = $values['bounceRecords'] ?? null;
        $this->createdAt = $values['createdAt'] ?? null;
        $this->dkim = $values['dkim'] ?? null;
        $this->dnsRecords = $values['dnsRecords'] ?? null;
        $this->dnsUpgrade = $values['dnsUpgrade'] ?? null;
        $this->dnsVerified = $values['dnsVerified'] ?? null;
        $this->domain = $values['domain'] ?? null;
        $this->id = $values['id'] ?? null;
        $this->lastVerifiedAt = $values['lastVerifiedAt'] ?? null;
        $this->mailFrom = $values['mailFrom'] ?? null;
        $this->message = $values['message'] ?? null;
        $this->nextVerificationAt = $values['nextVerificationAt'] ?? null;
        $this->readiness = $values['readiness'] ?? null;
        $this->readyToSend = $values['readyToSend'] ?? null;
        $this->replyTo = $values['replyTo'] ?? null;
        $this->spf = $values['spf'] ?? null;
        $this->status = $values['status'] ?? null;
        $this->tracking = $values['tracking'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
