<?php

namespace Sequenzy\Migrations;

use Psr\Http\Client\ClientInterface;
use Sequenzy\Core\Client\RawClient;
use Sequenzy\Migrations\Requests\ApprovePlanMigrationsRequest;
use Sequenzy\Migrations\Types\ApprovePlanMigrationsResponse;
use Sequenzy\Exceptions\SequenzyException;
use Sequenzy\Exceptions\SequenzyApiException;
use Sequenzy\Core\Json\JsonApiRequest;
use Sequenzy\Environments;
use Sequenzy\Core\Client\HttpMethod;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;
use Sequenzy\Migrations\Types\CancelMigrationsResponse;
use Sequenzy\Migrations\Requests\ConnectSourceMigrationsRequest;
use Sequenzy\Migrations\Types\ConnectSourceMigrationsResponse;
use Sequenzy\Migrations\Requests\DiscoverMarketoMigrationsRequest;
use Sequenzy\Migrations\Types\DiscoverMarketoMigrationsResponse;
use Sequenzy\Migrations\Types\DiscoverSourceMigrationsResponse;
use Sequenzy\Migrations\Types\GetAgentPackageMigrationsResponse;
use Sequenzy\Migrations\Types\GetRunMigrationsResponse;
use Sequenzy\Migrations\Requests\StartMigrationsRequest;
use Sequenzy\Migrations\Types\StartMigrationsResponse;

class MigrationsClient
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
     * Approves provider-neutral resources and freezes the execution plan for a migration run.
     *
     * Example:
     * ```php
     * $client->migrations->approvePlan(
     *     'runId',
     *     new ApprovePlanMigrationsRequest([
     *         'resourceIds' => [
     *             'resourceIds',
     *         ],
     *     ]),
     * );
     * ```
     *
     * @param string $runId
     * @param ApprovePlanMigrationsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?ApprovePlanMigrationsResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function approvePlan(string $runId, ApprovePlanMigrationsRequest $request, ?array $options = null): ?ApprovePlanMigrationsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "migrations/{$runId}/approve-plan",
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
                return ApprovePlanMigrationsResponse::fromJson($json);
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
     * Cancels queued/pre-execution runs immediately. Running imports move to cancel_requested while workers stop linked subscriber import chunks, then finish as canceled.
     *
     * Example:
     * ```php
     * $client->migrations->cancel(
     *     'runId',
     * );
     * ```
     *
     * @param string $runId
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?CancelMigrationsResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function cancel(string $runId, ?array $options = null): ?CancelMigrationsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "migrations/{$runId}/cancel",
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
                return CancelMigrationsResponse::fromJson($json);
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
     * Stores a provider credential on an existing migration run connection.
     *
     * Example:
     * ```php
     * $client->migrations->connectSource(
     *     'runId',
     *     new ConnectSourceMigrationsRequest([
     *         'credential' => 'credential',
     *         'provider' => 'provider',
     *     ]),
     * );
     * ```
     *
     * @param string $runId
     * @param ConnectSourceMigrationsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?ConnectSourceMigrationsResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function connectSource(string $runId, ConnectSourceMigrationsRequest $request, ?array $options = null): ?ConnectSourceMigrationsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "migrations/{$runId}/connect-source",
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
                return ConnectSourceMigrationsResponse::fromJson($json);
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
     * Requires integrations:manage and a verified account in the selected workspace. Saves an encrypted connection and queues a read-only scan of visible static lists, people, consent, fields, emails and Smart Campaigns. Each request creates a run. Check the existing run before retrying an uncertain request. Review the inventory and issues before approving and starting.
     *
     * Example:
     * ```php
     * $client->migrations->discoverMarketo(
     *     new DiscoverMarketoMigrationsRequest([
     *         'credential' => 'credential',
     *     ]),
     * );
     * ```
     *
     * @param DiscoverMarketoMigrationsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?DiscoverMarketoMigrationsResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function discoverMarketo(DiscoverMarketoMigrationsRequest $request, ?array $options = null): ?DiscoverMarketoMigrationsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "migrations/marketo",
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
                return DiscoverMarketoMigrationsResponse::fromJson($json);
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
     * Queues provider discovery for a migration run.
     *
     * Example:
     * ```php
     * $client->migrations->discoverSource(
     *     'runId',
     * );
     * ```
     *
     * @param string $runId
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?DiscoverSourceMigrationsResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function discoverSource(string $runId, ?array $options = null): ?DiscoverSourceMigrationsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "migrations/{$runId}/discover",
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
                return DiscoverSourceMigrationsResponse::fromJson($json);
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
     * Returns endpoint URLs and exact call sequence for an agent-assisted migration.
     *
     * Example:
     * ```php
     * $client->migrations->getAgentPackage(
     *     'runId',
     * );
     * ```
     *
     * @param string $runId
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?GetAgentPackageMigrationsResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function getAgentPackage(string $runId, ?array $options = null): ?GetAgentPackageMigrationsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "migrations/{$runId}/agent-package",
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
                return GetAgentPackageMigrationsResponse::fromJson($json);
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
     * Returns provider-neutral migration status, discovery, plan, progress, report and updatedAt. Use updatedAt as reviewedAt when approving or starting a Marketo run. While a run imports, progress.source (when the provider reports it, Klaviyo today) has step, stepLabel, profilesRead, profilesEstimate (lower bound or null), groupsDone, groupsTotal, contentDone, contentTotal, completedResourceIds and updatedAt.
     *
     * Example:
     * ```php
     * $client->migrations->getRun(
     *     'runId',
     * );
     * ```
     *
     * @param string $runId
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?GetRunMigrationsResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function getRun(string $runId, ?array $options = null): ?GetRunMigrationsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "migrations/{$runId}",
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
                return GetRunMigrationsResponse::fromJson($json);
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
     * Queues execution for an approved migration run. Queued or running runs return their current state without another execution or plan change. Completed, failed, canceled and cancel_requested runs return 400. At least one selected resource is required, from resourceIds or the previously approved plan. resourceOptions applies only with a nonempty resourceIds selection.
     *
     * Example:
     * ```php
     * $client->migrations->start(
     *     'runId',
     *     new StartMigrationsRequest([]),
     * );
     * ```
     *
     * @param string $runId
     * @param StartMigrationsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?StartMigrationsResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function start(string $runId, StartMigrationsRequest $request = new StartMigrationsRequest(), ?array $options = null): ?StartMigrationsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "migrations/{$runId}/start",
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
                return StartMigrationsResponse::fromJson($json);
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
