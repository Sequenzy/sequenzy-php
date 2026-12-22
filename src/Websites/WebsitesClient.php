<?php

namespace Sequenzy\Websites;

use Psr\Http\Client\ClientInterface;
use Sequenzy\Core\Client\RawClient;
use Sequenzy\Websites\Requests\AddWebsitesRequest;
use Sequenzy\Websites\Types\AddWebsitesResponse;
use Sequenzy\Exceptions\SequenzyException;
use Sequenzy\Exceptions\SequenzyApiException;
use Sequenzy\Core\Json\JsonApiRequest;
use Sequenzy\Environments;
use Sequenzy\Core\Client\HttpMethod;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;
use Sequenzy\Websites\Requests\ConfigureSendingDomainTrackingRequest;
use Sequenzy\Websites\Types\ConfigureSendingDomainTrackingResponse;
use Sequenzy\Websites\Types\DeleteWebsitesResponse;
use Sequenzy\Websites\Types\GetWebsitesResponse;
use Sequenzy\Websites\Types\ListWebsitesResponse;
use Sequenzy\Websites\Requests\StartSendingDomainDnsUpgradeRequest;
use Sequenzy\Websites\Types\StartSendingDomainDnsUpgradeResponse;
use Sequenzy\Websites\Types\VerifySendingDomainResponse;

class WebsitesClient
{
    /**
     * @var array{
     *   baseUrl?: string,
     *   client?: ClientInterface,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     * } $options @phpstan-ignore-next-line Property is used in endpoint methods via HttpEndpointGenerator
     */
    private array $options;

    /**
     * @var RawClient $client
     */
    private RawClient $client;

    /**
     * @param RawClient $client
     * @param ?array{
     *   baseUrl?: string,
     *   client?: ClientInterface,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     * } $options
     */
    public function __construct(
        RawClient $client,
        ?array $options = null,
    ) {
        $this->client = $client;
        $this->options = $options ?? [];
    }

    /**
     * Adds a sending domain to the authenticated company and returns the SPF, DKIM, MAIL FROM, DMARC, and tracking DNS records required for setup. Tracked links use the company tracking domain, shared by every sending domain: the first domain creates it under itself (links.<domain>) and returns its CNAME as dnsRecords.trackingRecord. It is optional and never gates verification or sending. A domain belongs to exactly one company, so confirm the target company before adding it.
     *
     * Example:
     * ```php
     * $client->websites->add(
     *     new AddWebsitesRequest([
     *         'domain' => 'domain',
     *     ]),
     * );
     * ```
     *
     * @param AddWebsitesRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?AddWebsitesResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function add(AddWebsitesRequest $request, ?array $options = null): ?AddWebsitesResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "websites",
                    method: HttpMethod::POST,
                    body: $request,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return AddWebsitesResponse::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new SequenzyException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new SequenzyException(message: $e->getMessage(), previous: $e);
        }
        throw new SequenzyApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * Sets the reply address for emails sent from this domain. It is used when an email has no Reply-To of its own; replyTo null goes back to the workspace default. Changing the workspace default reply address keeps it, except on a domain that shares a root domain with the old or new default, on a domain whose own reply address is the old or new default, and in a workspace with a single custom root domain. Send replyTo, trackingPrefix or both. trackingPrefix is deprecated: tracking is company-wide; use PUT /tracking-domain. It sets <trackingPrefix>.<domain> as the company tracking domain when the company has none; otherwise it is accepted but changes nothing, and the response message says so. Requires websites:write.
     *
     * Example:
     * ```php
     * $client->websites->configureSendingDomainTracking(
     *     'domain',
     *     new ConfigureSendingDomainTrackingRequest([]),
     * );
     * ```
     *
     * @param string $domain Configured sending domain
     * @param ConfigureSendingDomainTrackingRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?ConfigureSendingDomainTrackingResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function configureSendingDomainTracking(string $domain, ConfigureSendingDomainTrackingRequest $request = new ConfigureSendingDomainTrackingRequest(), ?array $options = null): ?ConfigureSendingDomainTrackingResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "websites/{$domain}",
                    method: HttpMethod::PATCH,
                    body: $request,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return ConfigureSendingDomainTrackingResponse::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new SequenzyException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new SequenzyException(message: $e->getMessage(), previous: $e);
        }
        throw new SequenzyApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * Permanently removes a custom sending domain from the authenticated company, deleting its sender profiles and cleaning up owned tracking hostnames, unverified receiving domains on the same hostname, and the SES identity. Senders are not copied to a domain of another brand (another root domain). They are copied first when the remaining domain has the same root domain, when the removed domain has the default sender, or when removing the last custom domain, which restores a shared sending domain. Returns 400 for built-in shared domains and 409 if any sender profile on the domain is used by a live campaign, active sequence, or transactional email. Requires websites:delete and owner or admin access.
     *
     * Example:
     * ```php
     * $client->websites->delete(
     *     'domain',
     * );
     * ```
     *
     * @param string $domain Configured custom sending domain to remove
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?DeleteWebsitesResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function delete(string $domain, ?array $options = null): ?DeleteWebsitesResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "websites/{$domain}",
                    method: HttpMethod::DELETE,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return DeleteWebsitesResponse::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new SequenzyException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new SequenzyException(message: $e->getMessage(), previous: $e);
        }
        throw new SequenzyApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * Returns verification status and DNS records for a sending domain.
     *
     * Example:
     * ```php
     * $client->websites->get(
     *     'domain',
     * );
     * ```
     *
     * @param string $domain Sending domain
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?GetWebsitesResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function get(string $domain, ?array $options = null): ?GetWebsitesResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "websites/{$domain}",
                    method: HttpMethod::GET,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return GetWebsitesResponse::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new SequenzyException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new SequenzyException(message: $e->getMessage(), previous: $e);
        }
        throw new SequenzyApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * Lists sending domains configured for the authenticated company.
     *
     * Example:
     * ```php
     * $client->websites->list();
     * ```
     *
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?ListWebsitesResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function list(?array $options = null): ?ListWebsitesResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "websites",
                    method: HttpMethod::GET,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return ListWebsitesResponse::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new SequenzyException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new SequenzyException(message: $e->getMessage(), previous: $e);
        }
        throw new SequenzyApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * Starts moving a verified sending domain onto the current per-domain CNAME record set without removing it. The domain keeps sending on its current records while the upgrade is in progress, and sender profiles and sequences stay as they are. Publish the CNAMEs in website.dnsUpgrade.records next to your current records; remove nothing yet. A workspace without a tracking domain gets links.<domain> (links2 to links5 when that name is in use), as when adding a new domain; publish its CNAME from website.dnsUpgrade.trackingRecord too, which also lists an existing tracking domain in this DNS zone while it is not verified (null otherwise). It is optional and never holds up the switch: until it is verified, links use the shared tracking domains. About an hour after the required ones (DKIM and the return path) are visible on public DNS (Google and Cloudflare resolvers), the domain switches by itself; the wait lets cached "does not exist" answers expire. Sequenzy prepares the sending setup of the domain separately and switches only once it is confirmed, so sending is normally not interrupted and no emails are held. If that is not possible for a domain, emails sent through Amazon SES can be held for a few minutes while SES confirms the new setup, then they go out. The domain also gets a new 2048-bit DKIM key; the key change adds no records of its own. An older SES-only domain needs a working DMARC record first, otherwise the request returns 400. Call POST /websites/{domain}/verify after publishing to check now; it does not skip the wait. After the switch, website.dnsUpgrade lists the old records to delete after deleteOldRecordsAfter; for an older SES-only domain these include the old return path records (MX and TXT at send.<domain> or bounce.<domain>) and the old DKIM record(s) (the DKIM TXT or the three Easy DKIM CNAMEs), and DMARC stays. Requires websites:write.
     *
     * Example:
     * ```php
     * $client->websites->startSendingDomainDnsUpgrade(
     *     'domain',
     *     new StartSendingDomainDnsUpgradeRequest([]),
     * );
     * ```
     *
     * @param string $domain Configured sending domain
     * @param StartSendingDomainDnsUpgradeRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?StartSendingDomainDnsUpgradeResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function startSendingDomainDnsUpgrade(string $domain, StartSendingDomainDnsUpgradeRequest $request = new StartSendingDomainDnsUpgradeRequest(), ?array $options = null): ?StartSendingDomainDnsUpgradeResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "websites/{$domain}/dns-upgrade",
                    method: HttpMethod::POST,
                    body: $request,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return StartSendingDomainDnsUpgradeResponse::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new SequenzyException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new SequenzyException(message: $e->getMessage(), previous: $e);
        }
        throw new SequenzyApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * Runs a fresh DNS and provider verification and returns normalized aggregate, SPF, DKIM, and MAIL FROM status and diagnostics. It does not check or set up receiving mail; use Verify receiving domain (/receiving-domains/{domain}/verify) for that.
     *
     * Example:
     * ```php
     * $client->websites->verifySendingDomain(
     *     'domain',
     * );
     * ```
     *
     * @param string $domain Configured sending domain
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?VerifySendingDomainResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function verifySendingDomain(string $domain, ?array $options = null): ?VerifySendingDomainResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "websites/{$domain}/verify",
                    method: HttpMethod::POST,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return VerifySendingDomainResponse::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new SequenzyException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new SequenzyException(message: $e->getMessage(), previous: $e);
        }
        throw new SequenzyApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }
}
