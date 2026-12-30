<?php

namespace Sequenzy\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Core\Types\Union;

class WorkspaceSsoChangeOne extends JsonSerializableType
{
    /**
     * @var value-of<WorkspaceSsoChangeOneAction> $action Owner only. Stage a credential on a tested provider. Both valid SAML keys work immediately. OIDC keeps the primary secret until promotion.
     */
    #[JsonProperty('action')]
    public string $action;

    /**
     * @var (
     *    WorkspaceSsoMetadataMetadataUrl
     *   |WorkspaceSsoMetadataMetadataXml
     *   |WorkspaceSsoChangeOneProviderCertificate
     *   |WorkspaceSsoChangeOneProviderClientSecret
     * ) $provider
     */
    #[JsonProperty('provider'), Union(WorkspaceSsoMetadataMetadataUrl::class, WorkspaceSsoMetadataMetadataXml::class, WorkspaceSsoChangeOneProviderCertificate::class, WorkspaceSsoChangeOneProviderClientSecret::class)]
    public WorkspaceSsoMetadataMetadataUrl|WorkspaceSsoMetadataMetadataXml|WorkspaceSsoChangeOneProviderCertificate|WorkspaceSsoChangeOneProviderClientSecret $provider;

    /**
     * @var string $revision
     */
    #[JsonProperty('revision')]
    public string $revision;

    /**
     * @param array{
     *   action: value-of<WorkspaceSsoChangeOneAction>,
     *   provider: (
     *    WorkspaceSsoMetadataMetadataUrl
     *   |WorkspaceSsoMetadataMetadataXml
     *   |WorkspaceSsoChangeOneProviderCertificate
     *   |WorkspaceSsoChangeOneProviderClientSecret
     * ),
     *   revision: string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->action = $values['action'];
        $this->provider = $values['provider'];
        $this->revision = $values['revision'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
