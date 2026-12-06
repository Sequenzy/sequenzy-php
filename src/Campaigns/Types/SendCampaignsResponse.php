<?php

namespace Sequenzy\Campaigns\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Core\Types\ArrayType;
use DateTime;
use Sequenzy\Core\Types\Date;

class SendCampaignsResponse extends JsonSerializableType
{
    /**
     * @var array<string, mixed> $campaign
     */
    #[JsonProperty('campaign'), ArrayType(['string' => 'mixed'])]
    public array $campaign;

    /**
     * @var string $previewUrl
     */
    #[JsonProperty('previewUrl')]
    public string $previewUrl;

    /**
     * @var DateTime $scheduledAt
     */
    #[JsonProperty('scheduledAt'), Date(Date::TYPE_DATETIME)]
    public DateTime $scheduledAt;

    /**
     * @var bool $success
     */
    #[JsonProperty('success')]
    public bool $success;

    /**
     * @param array{
     *   campaign: array<string, mixed>,
     *   previewUrl: string,
     *   scheduledAt: DateTime,
     *   success: bool,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->campaign = $values['campaign'];
        $this->previewUrl = $values['previewUrl'];
        $this->scheduledAt = $values['scheduledAt'];
        $this->success = $values['success'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
