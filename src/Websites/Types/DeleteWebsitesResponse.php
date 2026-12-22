<?php

namespace Sequenzy\Websites\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;

class DeleteWebsitesResponse extends JsonSerializableType
{
    /**
     * @var ?string $defaultSenderProfileId Company default sender profile ID after removal.
     */
    #[JsonProperty('defaultSenderProfileId')]
    public ?string $defaultSenderProfileId;

    /**
     * @var bool $deleted
     */
    #[JsonProperty('deleted')]
    public bool $deleted;

    /**
     * @var string $domain
     */
    #[JsonProperty('domain')]
    public string $domain;

    /**
     * @var string $id
     */
    #[JsonProperty('id')]
    public string $id;

    /**
     * @var ?string $restoredDomain Shared sending domain restored when removing the last custom domain, or null.
     */
    #[JsonProperty('restoredDomain')]
    public ?string $restoredDomain;

    /**
     * @var bool $success
     */
    #[JsonProperty('success')]
    public bool $success;

    /**
     * @param array{
     *   deleted: bool,
     *   domain: string,
     *   id: string,
     *   success: bool,
     *   defaultSenderProfileId?: ?string,
     *   restoredDomain?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->defaultSenderProfileId = $values['defaultSenderProfileId'] ?? null;
        $this->deleted = $values['deleted'];
        $this->domain = $values['domain'];
        $this->id = $values['id'];
        $this->restoredDomain = $values['restoredDomain'] ?? null;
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
