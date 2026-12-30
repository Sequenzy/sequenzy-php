<?php

namespace Sequenzy\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Core\Types\Union;
use DateTime;
use Sequenzy\Core\Types\Date;

class WorkspaceSsoResultSso extends JsonSerializableType
{
    /**
     * @var string $callbackUrl Redirect URI or assertion consumer URL.
     */
    #[JsonProperty('callbackUrl')]
    public string $callbackUrl;

    /**
     * @var bool $enforced
     */
    #[JsonProperty('enforced')]
    public bool $enforced;

    /**
     * @var string $entityId SAML audience and metadata URL.
     */
    #[JsonProperty('entityId')]
    public string $entityId;

    /**
     * @var bool $owner Whether the caller owns the workspace.
     */
    #[JsonProperty('owner')]
    public bool $owner;

    /**
     * @var (
     *    WorkspaceSsoResultSsoProviderClientAuth
     *   |WorkspaceSsoResultSsoProviderCurrent
     * )|null $provider Null when unconfigured or unavailable. Credentials are never returned.
     */
    #[JsonProperty('provider'), Union(WorkspaceSsoResultSsoProviderClientAuth::class, WorkspaceSsoResultSsoProviderCurrent::class, 'null')]
    public WorkspaceSsoResultSsoProviderClientAuth|WorkspaceSsoResultSsoProviderCurrent|null $provider;

    /**
     * @var ?string $revision Current configuration revision or null when unset.
     */
    #[JsonProperty('revision')]
    public ?string $revision;

    /**
     * @var ?WorkspaceSsoResultSsoRotation $rotation Pending replacement or null. A successful test checks the replacement alone.
     */
    #[JsonProperty('rotation')]
    public ?WorkspaceSsoResultSsoRotation $rotation;

    /**
     * @var string $settingsUrl
     */
    #[JsonProperty('settingsUrl')]
    public string $settingsUrl;

    /**
     * @var string $signInUrl Member link for a tested provider.
     */
    #[JsonProperty('signInUrl')]
    public string $signInUrl;

    /**
     * @var ?DateTime $testedAt Last successful test or null.
     */
    #[JsonProperty('testedAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $testedAt;

    /**
     * @var string $testUrl Complete the test in the admin's browser.
     */
    #[JsonProperty('testUrl')]
    public string $testUrl;

    /**
     * @param array{
     *   callbackUrl: string,
     *   enforced: bool,
     *   entityId: string,
     *   owner: bool,
     *   settingsUrl: string,
     *   signInUrl: string,
     *   testUrl: string,
     *   provider?: (
     *    WorkspaceSsoResultSsoProviderClientAuth
     *   |WorkspaceSsoResultSsoProviderCurrent
     * )|null,
     *   revision?: ?string,
     *   rotation?: ?WorkspaceSsoResultSsoRotation,
     *   testedAt?: ?DateTime,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->callbackUrl = $values['callbackUrl'];
        $this->enforced = $values['enforced'];
        $this->entityId = $values['entityId'];
        $this->owner = $values['owner'];
        $this->provider = $values['provider'] ?? null;
        $this->revision = $values['revision'] ?? null;
        $this->rotation = $values['rotation'] ?? null;
        $this->settingsUrl = $values['settingsUrl'];
        $this->signInUrl = $values['signInUrl'];
        $this->testedAt = $values['testedAt'] ?? null;
        $this->testUrl = $values['testUrl'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
