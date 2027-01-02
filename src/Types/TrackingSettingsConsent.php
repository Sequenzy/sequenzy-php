<?php

namespace Sequenzy\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Core\Types\ArrayType;

/**
 * Signup consent settings, as opposed to engagement measurement.
 */
class TrackingSettingsConsent extends JsonSerializableType
{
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
     * @var ?string $doubleOptInEmailId Confirmation email sent to pending contacts. Null when double opt-in has never been enabled; enabling it provisions one automatically.
     */
    #[JsonProperty('doubleOptInEmailId')]
    public ?string $doubleOptInEmailId;

    /**
     * @var ?bool $doubleOptInEnabled Whether new contacts must confirm by email before they become subscribed. When on, contacts added by forms, the API, and integrations start pending and are never sent marketing email until they confirm.
     */
    #[JsonProperty('doubleOptInEnabled')]
    public ?bool $doubleOptInEnabled;

    /**
     * @var ?bool $doubleOptInOneClick Allow confirmation from the email click in supported browsers for all valid workspace links. Some email scanners may confirm automatically. False requires a second click. Omit on update to keep the current value.
     */
    #[JsonProperty('doubleOptInOneClick')]
    public ?bool $doubleOptInOneClick;

    /**
     * @var ?string $doubleOptInRedirectUrl Where the hosted confirmation page sends subscribers after they confirm, as stored. Merge tags in its query string (such as `{{EMAIL}}`) are returned unfilled and are replaced with the confirming subscriber's values at redirect time. Null keeps them on the branded confirmation page.
     */
    #[JsonProperty('doubleOptInRedirectUrl')]
    public ?string $doubleOptInRedirectUrl;

    /**
     * @param array{
     *   blockedSignupCountries?: ?array<string>,
     *   blockedSignupDomains?: ?array<string>,
     *   doubleOptInEmailId?: ?string,
     *   doubleOptInEnabled?: ?bool,
     *   doubleOptInOneClick?: ?bool,
     *   doubleOptInRedirectUrl?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->blockedSignupCountries = $values['blockedSignupCountries'] ?? null;
        $this->blockedSignupDomains = $values['blockedSignupDomains'] ?? null;
        $this->doubleOptInEmailId = $values['doubleOptInEmailId'] ?? null;
        $this->doubleOptInEnabled = $values['doubleOptInEnabled'] ?? null;
        $this->doubleOptInOneClick = $values['doubleOptInOneClick'] ?? null;
        $this->doubleOptInRedirectUrl = $values['doubleOptInRedirectUrl'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
