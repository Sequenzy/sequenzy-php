<?php

namespace Sequenzy\Team;

use Psr\Http\Client\ClientInterface;
use Sequenzy\Core\Client\RawClient;
use Sequenzy\Team\Types\CancelInvitationTeamResponse;
use Sequenzy\Exceptions\SequenzyException;
use Sequenzy\Exceptions\SequenzyApiException;
use Sequenzy\Core\Json\JsonApiRequest;
use Sequenzy\Environments;
use Sequenzy\Core\Client\HttpMethod;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;
use Sequenzy\Team\Requests\GetWorkspaceSsoRequest;
use Sequenzy\Types\WorkspaceSsoResult;
use Sequenzy\Team\Requests\InviteTeamRequest;
use Sequenzy\Team\Types\InviteTeamResponse;
use Sequenzy\Team\Types\ListTeamResponse;
use Sequenzy\Team\Requests\UpdateWorkspaceSsoRequest;

class TeamClient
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
     * Cancels a pending or expired team invitation. Requires owner or admin access.
     *
     * Example:
     * ```php
     * $client->team->cancelInvitation(
     *     'invitationId',
     * );
     * ```
     *
     * @param string $invitationId Invitation ID.
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?CancelInvitationTeamResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function cancelInvitation(string $invitationId, ?array $options = null): ?CancelInvitationTeamResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "team/invitations/{$invitationId}",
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
                return CancelInvitationTeamResponse::fromJson($json);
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
     * Requires a verified admin or owner personal key with team:read. Member personal keys are blocked when SSO is required. Returns browser setup links and redacted status.
     *
     * Example:
     * ```php
     * $client->team->getWorkspaceSso(
     *     new GetWorkspaceSsoRequest([
     *         'companyId' => 'X-Company-Id',
     *     ]),
     * );
     * ```
     *
     * @param GetWorkspaceSsoRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?WorkspaceSsoResult
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function getWorkspaceSso(GetWorkspaceSsoRequest $request, ?array $options = null): ?WorkspaceSsoResult
    {
        $options = array_merge($this->options, $options ?? []);
        $headers = [];
        $headers['X-Company-Id'] = $request->companyId;
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "team/sso",
                    method: HttpMethod::GET,
                    headers: $headers,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return WorkspaceSsoResult::fromJson($json);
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
     * Adds an existing Sequenzy user with a confirmed email to the team directly, or emails an invitation to anyone else. Requires owner or admin access.
     *
     * Example:
     * ```php
     * $client->team->invite(
     *     new InviteTeamRequest([
     *         'email' => 'email',
     *         'role' => InviteTeamRequestRole::Admin->value,
     *     ]),
     * );
     * ```
     *
     * @param InviteTeamRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?InviteTeamResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function invite(InviteTeamRequest $request, ?array $options = null): ?InviteTeamResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "team/invitations",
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
                return InviteTeamResponse::fromJson($json);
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
     * Lists the company owner, team members, and pending or expired invitations.
     *
     * Example:
     * ```php
     * $client->team->list();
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
     * @return ?ListTeamResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function list(?array $options = null): ?ListTeamResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "team",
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
                return ListTeamResponse::fromJson($json);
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
     * Requires a verified admin or owner personal key with team:manage. Member personal keys are blocked when SSO is required. Replacing a provider clears tests and identity links. Only the owner can rotate credentials, enforce a tested provider, disable enforcement or remove the provider. Each rotation step changes the revision and clears pending sign-ins while retaining grants and links. Disabling rotates the revision and clears pending sign-ins and grants.
     *
     * Example:
     * ```php
     * $client->team->updateWorkspaceSso(
     *     new UpdateWorkspaceSsoRequest([
     *         'companyId' => 'X-Company-Id',
     *         'body' => new WorkspaceSsoChangeZero([
     *             'action' => WorkspaceSsoChangeZeroAction::Configure->value,
     *             'provider' => new WorkspaceSsoMetadataMetadataUrl([
     *                 'metadataUrl' => 'metadataUrl',
     *                 'protocol' => WorkspaceSsoMetadataMetadataUrlProtocol::Saml->value,
     *             ]),
     *         ]),
     *     ]),
     * );
     * ```
     *
     * @param UpdateWorkspaceSsoRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?WorkspaceSsoResult
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function updateWorkspaceSso(UpdateWorkspaceSsoRequest $request, ?array $options = null): ?WorkspaceSsoResult
    {
        $options = array_merge($this->options, $options ?? []);
        $headers = [];
        $headers['X-Company-Id'] = $request->companyId;
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "team/sso",
                    method: HttpMethod::POST,
                    headers: $headers,
                    body: $request->body,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return WorkspaceSsoResult::fromJson($json);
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
