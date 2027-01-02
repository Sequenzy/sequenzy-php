<?php

namespace Sequenzy\TrackingSettings\Requests;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\TrackingSettings\Types\UpdateTrackingSettingsRequestAutoUtmSettings;
use Sequenzy\Core\Types\ArrayType;

class UpdateTrackingSettingsRequest extends JsonSerializableType
{
    /**
     * @var ?bool $autoUtmEnabled Whether UTM parameters are appended to outbound links automatically. Enabling this with no stored parameters seeds the platform defaults.
     */
    #[JsonProperty('autoUtmEnabled')]
    public ?bool $autoUtmEnabled;

    /**
     * @var ?UpdateTrackingSettingsRequestAutoUtmSettings $autoUtmSettings UTM templates merged over the stored ones. Null resets every parameter to the platform defaults; a null field stops that parameter being emitted.
     */
    #[JsonProperty('autoUtmSettings')]
    public ?UpdateTrackingSettingsRequestAutoUtmSettings $autoUtmSettings;

    /**
     * @var ?array<string> $blockedSignupCountries Two-letter ISO country codes blocked for public signup and marketing email. Unknown locations pass. Defaults to empty. Replace the list or send [] to clear.
     */
    #[JsonProperty('blockedSignupCountries'), ArrayType(['string'])]
    public ?array $blockedSignupCountries;

    /**
     * @var ?array<string> $blockedSignupDomains Domains and their subdomains blocked for public signup and marketing email. Defaults to empty. Replace the list or send [] to clear.
     */
    #[JsonProperty('blockedSignupDomains'), ArrayType(['string'])]
    public ?array $blockedSignupDomains;

    /**
     * @var ?bool $clickTrackingEnabled Whether to rewrite links through the click-tracking redirect.
     */
    #[JsonProperty('clickTrackingEnabled')]
    public ?bool $clickTrackingEnabled;

    /**
     * @var ?int $defaultAttributionWindowHours Default revenue attribution window in hours.
     */
    #[JsonProperty('defaultAttributionWindowHours')]
    public ?int $defaultAttributionWindowHours;

    /**
     * @var ?bool $doubleOptInEnabled Whether new contacts must confirm by email before they become subscribed. This is the account-wide default that the per-request optInMode on subscriber creation overrides. Enabling it requires a sender profile and provisions the confirmation email automatically; it does not change contacts that are already active.
     */
    #[JsonProperty('doubleOptInEnabled')]
    public ?bool $doubleOptInEnabled;

    /**
     * @var ?bool $doubleOptInOneClick Allow confirmation from the email click in supported browsers for all valid workspace links. Some email scanners may confirm automatically. False requires a second click. Omit on update to keep the current value.
     */
    #[JsonProperty('doubleOptInOneClick')]
    public ?bool $doubleOptInOneClick;

    /**
     * @var ?string $doubleOptInRedirectUrl Where the hosted confirmation page sends subscribers after they confirm. Must be an http(s) URL of at most 500 characters after normalization; a bare domain is normalized to https. The query string may contain the merge tags `{{EMAIL}}`, `{{FIRST_NAME}}`, `{{LAST_NAME}}`, `{{SUBSCRIBER_ID}}`, `{{LISTS}}` and `{{TAGS}}` (`{{LISTS}}` is the names of the public lists the signup joins and `{{TAGS}}` the tags it applied, both comma-separated). They are replaced with the confirming subscriber's URL-encoded values at redirect time and are empty when a value is unknown, for example `https://example.com/welcome?name={{FIRST_NAME}}&email={{EMAIL}}`. Merge tags outside the query string and any other placeholders are left as written. Null (or an empty string) clears it, keeping subscribers on the confirmation page branded with the company's name, logo, and colors.
     */
    #[JsonProperty('doubleOptInRedirectUrl')]
    public ?string $doubleOptInRedirectUrl;

    /**
     * @var ?bool $emailContentStorageEnabled Whether to keep each sent email's rendered content and subject, and the IP address, user agent and country of opens and clicks. When false, sent-email records keep no body once the email is sent and store the email's name (campaign, template or sequence) in place of its subject, opens and clicks store no IP address, user agent or country, and view-in-browser links stop working. Body and subject rules apply to emails sent afterwards; IP address, user agent and country follow the setting at each open or click.
     */
    #[JsonProperty('emailContentStorageEnabled')]
    public ?bool $emailContentStorageEnabled;

    /**
     * @var ?bool $openTrackingEnabled Whether to embed the open-tracking pixel.
     */
    #[JsonProperty('openTrackingEnabled')]
    public ?bool $openTrackingEnabled;

    /**
     * @var ?bool $strictBotFilteringEnabled Opt-in aggressive bot detection (strict user-agent patterns, datacenter and Microsoft Azure IPs, fast campaign and sequence clicks from IPs clicking other recipients' emails, cross-send IP sweeps). Off by default; enabling it can lower reported open and click rates.
     */
    #[JsonProperty('strictBotFilteringEnabled')]
    public ?bool $strictBotFilteringEnabled;

    /**
     * @var ?bool $transactionalClickTrackingEnabled Click tracking default for sends through the Send Email API. Account-wide click tracking must also be enabled; per-send trackingSettings can only opt out.
     */
    #[JsonProperty('transactionalClickTrackingEnabled')]
    public ?bool $transactionalClickTrackingEnabled;

    /**
     * @var ?bool $transactionalOpenTrackingEnabled Open tracking default for sends through the Send Email API. Account-wide open tracking must also be enabled; per-send trackingSettings can only opt out.
     */
    #[JsonProperty('transactionalOpenTrackingEnabled')]
    public ?bool $transactionalOpenTrackingEnabled;

    /**
     * @var ?bool $transactionalReplyTrackingEnabled Reply tracking default for sends through the Send Email API. Account-wide reply tracking must also be enabled; per-send trackingSettings can only opt out.
     */
    #[JsonProperty('transactionalReplyTrackingEnabled')]
    public ?bool $transactionalReplyTrackingEnabled;

    /**
     * @var ?bool $unsubscribeTrackingEnabled Whether unsubscribe links that point to other services are routed through your tracking domain. Sequenzy's own unsubscribe and preference links, including the one-click unsubscribe header, always use your tracking domain (or the shared one). Actual unsubscribes and their email attribution are recorded either way.
     */
    #[JsonProperty('unsubscribeTrackingEnabled')]
    public ?bool $unsubscribeTrackingEnabled;

    /**
     * @param array{
     *   autoUtmEnabled?: ?bool,
     *   autoUtmSettings?: ?UpdateTrackingSettingsRequestAutoUtmSettings,
     *   blockedSignupCountries?: ?array<string>,
     *   blockedSignupDomains?: ?array<string>,
     *   clickTrackingEnabled?: ?bool,
     *   defaultAttributionWindowHours?: ?int,
     *   doubleOptInEnabled?: ?bool,
     *   doubleOptInOneClick?: ?bool,
     *   doubleOptInRedirectUrl?: ?string,
     *   emailContentStorageEnabled?: ?bool,
     *   openTrackingEnabled?: ?bool,
     *   strictBotFilteringEnabled?: ?bool,
     *   transactionalClickTrackingEnabled?: ?bool,
     *   transactionalOpenTrackingEnabled?: ?bool,
     *   transactionalReplyTrackingEnabled?: ?bool,
     *   unsubscribeTrackingEnabled?: ?bool,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->autoUtmEnabled = $values['autoUtmEnabled'] ?? null;
        $this->autoUtmSettings = $values['autoUtmSettings'] ?? null;
        $this->blockedSignupCountries = $values['blockedSignupCountries'] ?? null;
        $this->blockedSignupDomains = $values['blockedSignupDomains'] ?? null;
        $this->clickTrackingEnabled = $values['clickTrackingEnabled'] ?? null;
        $this->defaultAttributionWindowHours = $values['defaultAttributionWindowHours'] ?? null;
        $this->doubleOptInEnabled = $values['doubleOptInEnabled'] ?? null;
        $this->doubleOptInOneClick = $values['doubleOptInOneClick'] ?? null;
        $this->doubleOptInRedirectUrl = $values['doubleOptInRedirectUrl'] ?? null;
        $this->emailContentStorageEnabled = $values['emailContentStorageEnabled'] ?? null;
        $this->openTrackingEnabled = $values['openTrackingEnabled'] ?? null;
        $this->strictBotFilteringEnabled = $values['strictBotFilteringEnabled'] ?? null;
        $this->transactionalClickTrackingEnabled = $values['transactionalClickTrackingEnabled'] ?? null;
        $this->transactionalOpenTrackingEnabled = $values['transactionalOpenTrackingEnabled'] ?? null;
        $this->transactionalReplyTrackingEnabled = $values['transactionalReplyTrackingEnabled'] ?? null;
        $this->unsubscribeTrackingEnabled = $values['unsubscribeTrackingEnabled'] ?? null;
    }
}
