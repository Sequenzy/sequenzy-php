<?php

namespace Sequenzy\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Core\Types\ArrayType;

class SalesforceConfig extends JsonSerializableType
{
    /**
     * @var ?string $campaignId Salesforce Campaign ID. Omit or pass null to clear.
     */
    #[JsonProperty('campaignId')]
    public ?string $campaignId;

    /**
     * @var ?bool $campaignWrites Apply sf_campaign_request changes to Campaign members. Can add members only when membersOnly is false. Requires campaignId.
     */
    #[JsonProperty('campaignWrites')]
    public ?bool $campaignWrites;

    /**
     * @var ?bool $clickTasks Create owner Tasks for new campaign clicks after the first pass.
     */
    #[JsonProperty('clickTasks')]
    public ?bool $clickTasks;

    /**
     * @var ?string $contactOptInField Optional custom checkbox API name for confirmed marketing permission on new Contacts. Choose from optInFields. Omit or pass null to clear.
     */
    #[JsonProperty('contactOptInField')]
    public ?string $contactOptInField;

    /**
     * @var bool $enabled Enable recurring sync. Starts disabled after OAuth.
     */
    #[JsonProperty('enabled')]
    public bool $enabled;

    /**
     * @var ?string $leadOptInField Optional custom checkbox API name for confirmed marketing permission on new Leads. Choose from optInFields. Omit or pass null to clear.
     */
    #[JsonProperty('leadOptInField')]
    public ?string $leadOptInField;

    /**
     * @var ?array<SalesforceConfigMappingsItem> $mappings Omit or pass an empty array to clear mappings. Use each field and attribute once per object.
     */
    #[JsonProperty('mappings'), ArrayType([SalesforceConfigMappingsItem::class])]
    public ?array $mappings;

    /**
     * @var ?bool $membersOnly Only import members of the selected Campaign. Requires campaignId.
     */
    #[JsonProperty('membersOnly')]
    public ?bool $membersOnly;

    /**
     * @var value-of<SalesforceConfigScope> $scope Select visible people with email addresses. Converted Leads are excluded.
     */
    #[JsonProperty('scope')]
    public string $scope;

    /**
     * @var ?bool $stageEvents Trigger opportunity stage events for subscribed contacts after the first pass.
     */
    #[JsonProperty('stageEvents')]
    public ?bool $stageEvents;

    /**
     * @param array{
     *   enabled: bool,
     *   scope: value-of<SalesforceConfigScope>,
     *   campaignId?: ?string,
     *   campaignWrites?: ?bool,
     *   clickTasks?: ?bool,
     *   contactOptInField?: ?string,
     *   leadOptInField?: ?string,
     *   mappings?: ?array<SalesforceConfigMappingsItem>,
     *   membersOnly?: ?bool,
     *   stageEvents?: ?bool,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->campaignId = $values['campaignId'] ?? null;
        $this->campaignWrites = $values['campaignWrites'] ?? null;
        $this->clickTasks = $values['clickTasks'] ?? null;
        $this->contactOptInField = $values['contactOptInField'] ?? null;
        $this->enabled = $values['enabled'];
        $this->leadOptInField = $values['leadOptInField'] ?? null;
        $this->mappings = $values['mappings'] ?? null;
        $this->membersOnly = $values['membersOnly'] ?? null;
        $this->scope = $values['scope'];
        $this->stageEvents = $values['stageEvents'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
