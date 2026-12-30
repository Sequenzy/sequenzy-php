<?php

namespace Sequenzy\Integrations\Requests;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Integrations\Types\ConnectIntegrationsRequestHistoryImport;
use Sequenzy\Integrations\Types\ConnectIntegrationsRequestProvider;
use Sequenzy\Integrations\Types\ConnectIntegrationsRequestSettings;

class ConnectIntegrationsRequest extends JsonSerializableType
{
    /**
     * @var ?string $apiKey Provider API key. Required for polar, paddle, dodo, agentaos, lemon_squeezy, whop, revenuecat, creem, chargebee, affonso, attio, and sparkloop. AgentaOS accepts test (sk_test_...) or live (sk_live_...) keys and derives the mode from the prefix. RevenueCat uses a secret REST API v2 key with Projects read and Customers read permissions. Attio uses the workspace access token. SparkLoop uses the API key from Settings → Integrations.
     */
    #[JsonProperty('apiKey')]
    public ?string $apiKey;

    /**
     * @var ?ConnectIntegrationsRequestHistoryImport $historyImport PostHog and Segment only. Imports event history after connecting: PostHog reads the project archive (projectId + personalApiKey); Segment walks your existing contacts' Unify profiles (spaceId + profileApiToken) and covers at most the last 14 days the Profile API serves, because Segment has no bulk event export.
     */
    #[JsonProperty('historyImport')]
    public ?ConnectIntegrationsRequestHistoryImport $historyImport;

    /**
     * @var value-of<ConnectIntegrationsRequestProvider> $provider Provider to connect.
     */
    #[JsonProperty('provider')]
    public string $provider;

    /**
     * @var ?string $providerAccountId Provider account id: Waffo Pancake store ID (STO_...), Paddle seller ID, Dodo business ID, Lemon Squeezy numeric store ID, Whop company ID, Creem store ID, or Chargebee site name. Polar and AgentaOS resolve it from the API key. RevenueCat resolves its project ID from the API key; pass it only when the key can access several projects. Superwall, Adapty, Mixpanel, and Amplitude do not use one. SparkLoop: the publication ID (pub_...), required only when the account has several publications.
     */
    #[JsonProperty('providerAccountId')]
    public ?string $providerAccountId;

    /**
     * @var ?ConnectIntegrationsRequestSettings $settings PostHog, Segment, and Amplitude: event delivery scope. PostHog also takes matchByDistinctId. Mixpanel takes no settings. Attio: listMap (Sequenzy list id to Attio list id or slug) and syncCompanyFromDomain. SparkLoop: listIds for new referrals. On a PostHog reconnect, the settings you pass merge onto the stored ones.
     */
    #[JsonProperty('settings')]
    public ?ConnectIntegrationsRequestSettings $settings;

    /**
     * @var ?string $webhookSecret Signing secret of the provider webhook. Optional for lemon_squeezy managed provisioning and for sparkloop, and unused by waffo and attio; required for other providers. Lemon Squeezy manual secrets use 16-40 characters. For Chargebee, pass username:password. For RevenueCat, pass at least 16 characters: the authorization header value set on the RevenueCat webhook, or its HMAC signing secret. For Superwall, pass the webhook's whsec_ signing secret, the only credential it needs. For Adapty, pass at least 16 characters: the authorization header value set on the Adapty webhook. For Segment, use 16-153 UTF-8 bytes. For Mixpanel and Amplitude, choose a random value of 16-153 characters without spaces or colons: Mixpanel sends it as the Basic auth password of its webhook destination (any username), Amplitude in an X-Webhook-Secret header. For SparkLoop, omit it so Sequenzy authenticates deliveries with a secret in the webhook URL it registers, or pass the account's webhook authentication token to verify the SparkLoop-Token header instead.
     */
    #[JsonProperty('webhookSecret')]
    public ?string $webhookSecret;

    /**
     * @param array{
     *   provider: value-of<ConnectIntegrationsRequestProvider>,
     *   apiKey?: ?string,
     *   historyImport?: ?ConnectIntegrationsRequestHistoryImport,
     *   providerAccountId?: ?string,
     *   settings?: ?ConnectIntegrationsRequestSettings,
     *   webhookSecret?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->apiKey = $values['apiKey'] ?? null;
        $this->historyImport = $values['historyImport'] ?? null;
        $this->provider = $values['provider'];
        $this->providerAccountId = $values['providerAccountId'] ?? null;
        $this->settings = $values['settings'] ?? null;
        $this->webhookSecret = $values['webhookSecret'] ?? null;
    }
}
