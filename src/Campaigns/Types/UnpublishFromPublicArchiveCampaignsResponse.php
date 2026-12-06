<?php

namespace Sequenzy\Campaigns\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;

class UnpublishFromPublicArchiveCampaignsResponse extends JsonSerializableType
{
    /**
     * @var ?bool $archiveLive True while the archive is enabled and the campaign is published and sent. It does not reflect account standing, which the public page also needs.
     */
    #[JsonProperty('archiveLive')]
    public ?bool $archiveLive;

    /**
     * @var ?string $archiveSlug The issue's URL slug, created on first publish and kept when unpublishing. Null if the campaign has never been published.
     */
    #[JsonProperty('archiveSlug')]
    public ?string $archiveSlug;

    /**
     * @var ?string $archiveUrl Where the issue is or will be listed. Null when unpublished.
     */
    #[JsonProperty('archiveUrl')]
    public ?string $archiveUrl;

    /**
     * @var ?string $campaignId
     */
    #[JsonProperty('campaignId')]
    public ?string $campaignId;

    /**
     * @var ?bool $publicArchive Whether the campaign is now flagged for the archive.
     */
    #[JsonProperty('publicArchive')]
    public ?bool $publicArchive;

    /**
     * @var ?bool $success
     */
    #[JsonProperty('success')]
    public ?bool $success;

    /**
     * @param array{
     *   archiveLive?: ?bool,
     *   archiveSlug?: ?string,
     *   archiveUrl?: ?string,
     *   campaignId?: ?string,
     *   publicArchive?: ?bool,
     *   success?: ?bool,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->archiveLive = $values['archiveLive'] ?? null;
        $this->archiveSlug = $values['archiveSlug'] ?? null;
        $this->archiveUrl = $values['archiveUrl'] ?? null;
        $this->campaignId = $values['campaignId'] ?? null;
        $this->publicArchive = $values['publicArchive'] ?? null;
        $this->success = $values['success'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
