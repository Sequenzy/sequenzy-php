<?php

namespace Sequenzy\TrackingDomain;

use Psr\Http\Client\ClientInterface;
use Sequenzy\Core\Client\RawClient;
use Sequenzy\TrackingDomain\Requests\GetTrackingDomainRequest;
use Sequenzy\TrackingDomain\Types\GetTrackingDomainResponse;
use Sequenzy\Exceptions\SequenzyException;
use Sequenzy\Exceptions\SequenzyApiException;
use Sequenzy\Core\Json\JsonApiRequest;
use Sequenzy\Environments;
use Sequenzy\Core\Client\HttpMethod;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;
use Sequenzy\TrackingDomain\Requests\RemoveTrackingDomainRequest;
use Sequenzy\TrackingDomain\Types\RemoveTrackingDomainResponse;
use Sequenzy\TrackingDomain\Requests\SetTrackingDomainRequest;
use Sequenzy\TrackingDomain\Types\SetTrackingDomainResponse;
use Sequenzy\TrackingDomain\Requests\VerifyTrackingDomainRequest;
use Sequenzy\TrackingDomain\Types\VerifyTrackingDomainResponse;

class TrackingDomainClient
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
     * Returns the workspace default tracking domain (or the tracking domain resolved for a specific sendingDomain), plus all active workspace tracking domains and per-sending-domain mappings. Requires the account:read scope.
     *
     * Example:
     * ```php
     * $client->trackingDomain->getTrackingDomain(
     *     new GetTrackingDomainRequest([]),
     * );
     * ```
     *
     * @param GetTrackingDomainRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?GetTrackingDomainResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function getTrackingDomain(GetTrackingDomainRequest $request = new GetTrackingDomainRequest(), ?array $options = null): ?GetTrackingDomainResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->sendingDomain != null) {
            $query['sendingDomain'] = $request->sendingDomain;
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "tracking-domain",
                    method: HttpMethod::GET,
                    query: $query,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return GetTrackingDomainResponse::fromJson($json);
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
     * Removes the workspace default tracking domain, or the tracking domain matching sendingDomain or domain query parameters. New emails for affected sending domains use the shared Sequenzy tracking domain, and links and images in emails already sent through the removed domain stop working. Removing when none is set succeeds with removed false. Requires the companies:manage scope plus owner or admin access.
     *
     * Example:
     * ```php
     * $client->trackingDomain->removeTrackingDomain(
     *     new RemoveTrackingDomainRequest([]),
     * );
     * ```
     *
     * @param RemoveTrackingDomainRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?RemoveTrackingDomainResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function removeTrackingDomain(RemoveTrackingDomainRequest $request = new RemoveTrackingDomainRequest(), ?array $options = null): ?RemoveTrackingDomainResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->domain != null) {
            $query['domain'] = $request->domain;
        }
        if ($request->sendingDomain != null) {
            $query['sendingDomain'] = $request->sendingDomain;
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "tracking-domain",
                    method: HttpMethod::DELETE,
                    query: $query,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return RemoveTrackingDomainResponse::fromJson($json);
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
     * Sets or changes the workspace default tracking domain, or configures a specific sendingDomain override (including switching that sending domain to Sequenzy's shared tracking domain with useShared). Any subdomain the caller controls works; a bare registrable domain is rejected because it cannot hold a CNAME. Publish the returned cnameRecord. Sending never waits for it; new emails use the shared Sequenzy tracking domain until it verifies. Saving the current hostname again only rechecks it. Changing the hostname keeps the previous one serving links in emails already sent while its old CNAME stays. Requires the companies:manage scope plus owner or admin access.
     *
     * Example:
     * ```php
     * $client->trackingDomain->setTrackingDomain(
     *     new SetTrackingDomainRequest([]),
     * );
     * ```
     *
     * @param SetTrackingDomainRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?SetTrackingDomainResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function setTrackingDomain(SetTrackingDomainRequest $request = new SetTrackingDomainRequest(), ?array $options = null): ?SetTrackingDomainResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "tracking-domain",
                    method: HttpMethod::PUT,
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
                return SetTrackingDomainResponse::fromJson($json);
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
     * Checks a tracking domain's CNAME and HTTPS certificate now instead of waiting for automatic checks. Defaults to the workspace default tracking domain unless sendingDomain or domain is provided. Requires the companies:manage scope plus owner or admin access.
     *
     * Example:
     * ```php
     * $client->trackingDomain->verifyTrackingDomain(
     *     new VerifyTrackingDomainRequest([]),
     * );
     * ```
     *
     * @param VerifyTrackingDomainRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?VerifyTrackingDomainResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function verifyTrackingDomain(VerifyTrackingDomainRequest $request = new VerifyTrackingDomainRequest(), ?array $options = null): ?VerifyTrackingDomainResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->domain != null) {
            $query['domain'] = $request->domain;
        }
        if ($request->sendingDomain != null) {
            $query['sendingDomain'] = $request->sendingDomain;
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "tracking-domain/verify",
                    method: HttpMethod::POST,
                    query: $query,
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
                return VerifyTrackingDomainResponse::fromJson($json);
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
