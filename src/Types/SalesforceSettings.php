<?php

namespace Sequenzy\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Core\Types\ArrayType;
use DateTime;
use Sequenzy\Core\Types\Date;

class SalesforceSettings extends JsonSerializableType
{
    /**
     * @var ?array<SalesforceSettingsCampaignsItem> $campaigns Present only on reads with catalog=true.
     */
    #[JsonProperty('campaigns'), ArrayType([SalesforceSettingsCampaignsItem::class])]
    public ?array $campaigns;

    /**
     * @var SalesforceConfig $config
     */
    #[JsonProperty('config')]
    public SalesforceConfig $config;

    /**
     * @var ?string $error
     */
    #[JsonProperty('error')]
    public ?string $error;

    /**
     * @var int $errors
     */
    #[JsonProperty('errors')]
    public int $errors;

    /**
     * @var string $integrationId
     */
    #[JsonProperty('integrationId')]
    public string $integrationId;

    /**
     * @var ?DateTime $lastSyncAt
     */
    #[JsonProperty('lastSyncAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $lastSyncAt;

    /**
     * @var ?DateTime $nextAttemptAt
     */
    #[JsonProperty('nextAttemptAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $nextAttemptAt;

    /**
     * @var ?array<SalesforceSettingsOptInFieldsItem> $optInFields Eligible custom checkboxes on catalog reads. Preselected and calculated fields are excluded. You must confirm which field records marketing permission.
     */
    #[JsonProperty('optInFields'), ArrayType([SalesforceSettingsOptInFieldsItem::class])]
    public ?array $optInFields;

    /**
     * @var string $orgId
     */
    #[JsonProperty('orgId')]
    public string $orgId;

    /**
     * @var ?value-of<SalesforceSettingsPhase> $phase
     */
    #[JsonProperty('phase')]
    public ?string $phase;

    /**
     * @var value-of<SalesforceSettingsProvider> $provider
     */
    #[JsonProperty('provider')]
    public string $provider;

    /**
     * @var string $revision
     */
    #[JsonProperty('revision')]
    public string $revision;

    /**
     * @var int $skipped
     */
    #[JsonProperty('skipped')]
    public int $skipped;

    /**
     * @var ?string $status Idle, queued, syncing, completed, degraded or failed, in lowercase.
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @var int $synced
     */
    #[JsonProperty('synced')]
    public int $synced;

    /**
     * @param array{
     *   config: SalesforceConfig,
     *   errors: int,
     *   integrationId: string,
     *   orgId: string,
     *   provider: value-of<SalesforceSettingsProvider>,
     *   revision: string,
     *   skipped: int,
     *   synced: int,
     *   campaigns?: ?array<SalesforceSettingsCampaignsItem>,
     *   error?: ?string,
     *   lastSyncAt?: ?DateTime,
     *   nextAttemptAt?: ?DateTime,
     *   optInFields?: ?array<SalesforceSettingsOptInFieldsItem>,
     *   phase?: ?value-of<SalesforceSettingsPhase>,
     *   status?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->campaigns = $values['campaigns'] ?? null;
        $this->config = $values['config'];
        $this->error = $values['error'] ?? null;
        $this->errors = $values['errors'];
        $this->integrationId = $values['integrationId'];
        $this->lastSyncAt = $values['lastSyncAt'] ?? null;
        $this->nextAttemptAt = $values['nextAttemptAt'] ?? null;
        $this->optInFields = $values['optInFields'] ?? null;
        $this->orgId = $values['orgId'];
        $this->phase = $values['phase'] ?? null;
        $this->provider = $values['provider'];
        $this->revision = $values['revision'];
        $this->skipped = $values['skipped'];
        $this->status = $values['status'] ?? null;
        $this->synced = $values['synced'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
