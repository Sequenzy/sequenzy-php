<?php

namespace Sequenzy\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Core\Types\Union;

class WorkspaceSsoChangeZero extends JsonSerializableType
{
    /**
     * @var value-of<WorkspaceSsoChangeZeroAction> $action
     */
    #[JsonProperty('action')]
    public string $action;

    /**
     * @var (
     *    WorkspaceSsoMetadataMetadataUrl
     *   |WorkspaceSsoMetadataMetadataXml
     *   |WorkspaceSsoChangeZeroProviderClientAuth
     *   |WorkspaceSsoChangeZeroProviderCertificate
     * ) $provider
     */
    #[JsonProperty('provider'), Union(WorkspaceSsoMetadataMetadataUrl::class, WorkspaceSsoMetadataMetadataXml::class, WorkspaceSsoChangeZeroProviderClientAuth::class, WorkspaceSsoChangeZeroProviderCertificate::class)]
    public WorkspaceSsoMetadataMetadataUrl|WorkspaceSsoMetadataMetadataXml|WorkspaceSsoChangeZeroProviderClientAuth|WorkspaceSsoChangeZeroProviderCertificate $provider;

    /**
     * @var ?string $revision Use null for initial setup or the current revision for replacement.
     */
    #[JsonProperty('revision')]
    public ?string $revision;

    /**
     * @param array{
     *   action: value-of<WorkspaceSsoChangeZeroAction>,
     *   provider: (
     *    WorkspaceSsoMetadataMetadataUrl
     *   |WorkspaceSsoMetadataMetadataXml
     *   |WorkspaceSsoChangeZeroProviderClientAuth
     *   |WorkspaceSsoChangeZeroProviderCertificate
     * ),
     *   revision?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->action = $values['action'];
        $this->provider = $values['provider'];
        $this->revision = $values['revision'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
