<?php

namespace Sequenzy\Account\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;

/**
 * Effective key and workspace role permissions, independent of sender and workspace state.
 */
class GetWorkspaceBriefResponseBriefPermissions extends JsonSerializableType
{
    /**
     * @var ?bool $canSendCampaigns
     */
    #[JsonProperty('canSendCampaigns')]
    public ?bool $canSendCampaigns;

    /**
     * @var ?bool $canSendLive True if you can send campaigns or transactional email.
     */
    #[JsonProperty('canSendLive')]
    public ?bool $canSendLive;

    /**
     * @var ?bool $canSendTest
     */
    #[JsonProperty('canSendTest')]
    public ?bool $canSendTest;

    /**
     * @var ?bool $canSendTransactional
     */
    #[JsonProperty('canSendTransactional')]
    public ?bool $canSendTransactional;

    /**
     * @param array{
     *   canSendCampaigns?: ?bool,
     *   canSendLive?: ?bool,
     *   canSendTest?: ?bool,
     *   canSendTransactional?: ?bool,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->canSendCampaigns = $values['canSendCampaigns'] ?? null;
        $this->canSendLive = $values['canSendLive'] ?? null;
        $this->canSendTest = $values['canSendTest'] ?? null;
        $this->canSendTransactional = $values['canSendTransactional'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
