<?php

namespace Sequenzy\Campaigns;

use Psr\Http\Client\ClientInterface;
use Sequenzy\Core\Client\RawClient;
use Sequenzy\Campaigns\Types\CancelCampaignsResponse;
use Sequenzy\Exceptions\SequenzyException;
use Sequenzy\Exceptions\SequenzyApiException;
use Sequenzy\Core\Json\JsonApiRequest;
use Sequenzy\Environments;
use Sequenzy\Core\Client\HttpMethod;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;
use Sequenzy\Campaigns\Requests\CheckCampaignsRequest;
use Sequenzy\Types\CheckEmailResponse;
use Sequenzy\Campaigns\Requests\CreateCampaignsRequest;
use Sequenzy\Campaigns\Types\CreateCampaignsResponse;
use Sequenzy\Campaigns\Requests\CreateForAudienceCampaignsRequest;
use Sequenzy\Campaigns\Types\CreateForAudienceCampaignsResponse;
use Sequenzy\Campaigns\Requests\CreateGoalCampaignsRequest;
use Sequenzy\Campaigns\Types\CreateGoalCampaignsResponse;
use Sequenzy\Campaigns\Types\CreateShareLinkCampaignsResponse;
use Sequenzy\Campaigns\Requests\CreateVariationCampaignsRequest;
use Sequenzy\Types\EmailVariationResponse;
use Sequenzy\Campaigns\Types\DeleteCampaignsResponse;
use Sequenzy\Campaigns\Types\DeleteGoalCampaignsResponse;
use Sequenzy\Campaigns\Types\DiscardVariationCampaignsResponse;
use Sequenzy\Campaigns\Requests\DuplicateCampaignsRequest;
use Sequenzy\Campaigns\Types\DuplicateCampaignsResponse;
use Sequenzy\Campaigns\Requests\EditVariationCampaignsRequest;
use Sequenzy\Campaigns\Types\EditVariationCampaignsResponse;
use Sequenzy\Campaigns\Requests\GenerateVariationsCampaignsRequest;
use Sequenzy\Campaigns\Types\GenerateVariationsCampaignsResponse;
use Sequenzy\Campaigns\Requests\GenerateVariationSectionOptionsCampaignsRequest;
use Sequenzy\Campaigns\Types\GenerateVariationSectionOptionsCampaignsResponse;
use Sequenzy\Campaigns\Types\GetCampaignsResponse;
use Sequenzy\Campaigns\Types\GetAudienceCampaignsResponse;
use Sequenzy\Campaigns\Requests\GetConditionalBlockStatsAliasCampaignsRequest;
use Sequenzy\Campaigns\Types\GetConditionalBlockStatsAliasCampaignsResponse;
use Sequenzy\Core\Json\JsonSerializer;
use Sequenzy\Campaigns\Requests\ListCampaignsRequest;
use Sequenzy\Campaigns\Types\ListCampaignsResponse;
use Sequenzy\Campaigns\Requests\ListConditionalBlockSubscribersAliasCampaignsRequest;
use Sequenzy\Campaigns\Types\ListConditionalBlockSubscribersAliasCampaignsResponse;
use Sequenzy\Campaigns\Types\ListGoalsCampaignsResponse;
use Sequenzy\Campaigns\Types\ListVariationsCampaignsResponse;
use Sequenzy\Campaigns\Types\PauseCampaignsResponse;
use Sequenzy\Campaigns\Requests\PreviewComputedDataCampaignsRequest;
use Sequenzy\Campaigns\Types\PreviewComputedDataCampaignsResponse;
use Sequenzy\Campaigns\Types\PublishToPublicArchiveCampaignsResponse;
use Sequenzy\Campaigns\Requests\RenderCampaignsRequest;
use Sequenzy\Types\RenderEmailResponse;
use Sequenzy\Campaigns\Types\ResendToNonOpenersCampaignsResponse;
use Sequenzy\Campaigns\Requests\ResumeCampaignsRequest;
use Sequenzy\Campaigns\Types\ResumeCampaignsResponse;
use Sequenzy\Campaigns\Types\RevokeShareLinkCampaignsResponse;
use Sequenzy\Campaigns\Requests\SaveAudienceAsSegmentCampaignsRequest;
use Sequenzy\Campaigns\Types\SaveAudienceAsSegmentCampaignsResponse;
use Sequenzy\Campaigns\Requests\ScheduleCampaignsRequest;
use Sequenzy\Campaigns\Types\ScheduleCampaignsResponse;
use Sequenzy\Campaigns\Requests\SendCampaignsRequest;
use Sequenzy\Campaigns\Types\SendCampaignsResponse;
use Sequenzy\Campaigns\Requests\SendTestCampaignsRequest;
use Sequenzy\Campaigns\Types\SendTestCampaignsResponse;
use Sequenzy\Campaigns\Types\UnpublishFromPublicArchiveCampaignsResponse;
use Sequenzy\Campaigns\Types\UnscheduleCampaignsResponse;
use Sequenzy\Campaigns\Requests\UpdateCampaignsRequest;
use Sequenzy\Campaigns\Types\UpdateCampaignsResponse;
use Sequenzy\Campaigns\Requests\UpdateGoalCampaignsRequest;
use Sequenzy\Campaigns\Types\UpdateGoalCampaignsResponse;
use Sequenzy\Campaigns\Requests\UpdateVariationCampaignsRequest;
use Sequenzy\Campaigns\Types\UseVariationCampaignsResponse;

class CampaignsClient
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
     * Cancels a sending, paused, scheduled, waiting_approval, waiting_reply, or rejected campaign and removes any pending send jobs.
     *
     * Example:
     * ```php
     * $client->campaigns->cancel(
     *     'campaignId',
     * );
     * ```
     *
     * @param string $campaignId Campaign ID
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?CancelCampaignsResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function cancel(string $campaignId, ?array $options = null): ?CancelCampaignsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "campaigns/{$campaignId}/cancel",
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
                return CancelCampaignsResponse::fromJson($json);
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
     * Run the pre-send email check on a saved campaign: the same rules as the editor's email checker, plus live verification of every link and image, including links in every A/B variant and translation unless variantId or locale pins one version. Read-only: this never sends or modifies anything, and uses POST only so personalization input can travel in a request body.
     *
     * Example:
     * ```php
     * $client->campaigns->check(
     *     'campaignId',
     *     new CheckCampaignsRequest([
     *         'body' => new CheckEmailRequest([]),
     *     ]),
     * );
     * ```
     *
     * @param string $campaignId Campaign ID
     * @param CheckCampaignsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?CheckEmailResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function check(string $campaignId, CheckCampaignsRequest $request, ?array $options = null): ?CheckEmailResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "campaigns/{$campaignId}/check",
                    method: HttpMethod::POST,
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
                return CheckEmailResponse::fromJson($json);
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
     * Creates a campaign and linked email from at most one of prompt, HTML, Sequenzy blocks, or an existing template. Omit all content sources to create an empty draft. A draft built from your own blocks, or an empty one, starts on your brand like a prompt-generated email does - the saved AI style's theme and font (or your company font when no style is saved), plus a logo when the format is branded and your default footer when the blocks have none. Blocks you send are never removed or restyled, and an explicit `emailPreset` decides the logo and footer instead. HTML content and imported `sent` campaigns are stored as sent. To match one specific email, pass its `emailId` as `templateId`; it copies that email's blocks and theme. Optional From/Reply-To inputs create or select profiles; From addresses require a verified sending domain. Defaults to draft. Use status `sent` only to archive an imported/already-sent campaign. Marketer account keys must choose existing sender and Reply-To profiles; requests requiring new profiles return 400 before creating profiles, labels, or campaign/sequence changes, including nested steps and branches.
     *
     * Example:
     * ```php
     * $client->campaigns->create(
     *     new CreateCampaignsRequest([
     *         'html' => '<p>Hello there!</p>',
     *         'labels' => [
     *             'edm',
     *             'api',
     *         ],
     *         'name' => 'April Launch',
     *         'preheaderText' => 'A short preview for the inbox',
     *         'subject' => 'A quick update',
     *     ]),
     * );
     * ```
     *
     * @param CreateCampaignsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?CreateCampaignsResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function create(CreateCampaignsRequest $request, ?array $options = null): ?CreateCampaignsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "campaigns",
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
                return CreateCampaignsResponse::fromJson($json);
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
     * Creates a blank draft and freezes distinct contacts from a complete contact selection or email-activity drilldown. Requires campaigns:write and subscribers:read, plus analytics:read for activity. Maximum 100,000 contacts and 8 MiB stored audience JSON. No sending domain or send permission is required for drafting. Membership is saved now; active status and email eligibility are checked again at send time. Deleted historical analytics contacts are omitted. Read, replace or clear targetLists using the existing campaign endpoints.
     *
     * Example:
     * ```php
     * $client->campaigns->createForAudience(
     *     new CreateForAudienceCampaignsRequest([
     *         'selection' => new CreateForAudienceCampaignsRequestSelection([
     *             'source' => CreateForAudienceCampaignsRequestSelectionSource::Contacts->value,
     *         ]),
     *     ]),
     * );
     * ```
     *
     * @param CreateForAudienceCampaignsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?CreateForAudienceCampaignsResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function createForAudience(CreateForAudienceCampaignsRequest $request, ?array $options = null): ?CreateForAudienceCampaignsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "campaigns/from-audience",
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
                return CreateForAudienceCampaignsResponse::fromJson($json);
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
     * Creates an event, subscriber-attribute, or tag-applied conversion goal on one email campaign. SMS campaigns are not supported. The attribution window defaults to 168 hours when omitted.
     *
     * Example:
     * ```php
     * $client->campaigns->createGoal(
     *     'campaignId',
     *     new CreateGoalCampaignsRequest([]),
     * );
     * ```
     *
     * @param string $campaignId
     * @param CreateGoalCampaignsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?CreateGoalCampaignsResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function createGoal(string $campaignId, CreateGoalCampaignsRequest $request = new CreateGoalCampaignsRequest(), ?array $options = null): ?CreateGoalCampaignsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "campaigns/{$campaignId}/goals",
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
                return CreateGoalCampaignsResponse::fromJson($json);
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
     * Creates (or fetches) the campaign's public view-in-browser link. The hosted page renders an anonymized copy - sample contact, inert unsubscribe link, no open/click tracking - so the URL is safe to forward to anyone. Idempotent - an already-active link is returned with created=false instead of being rotated. Email campaigns only.
     *
     * Example:
     * ```php
     * $client->campaigns->createShareLink(
     *     'campaignId',
     * );
     * ```
     *
     * @param string $campaignId Campaign ID
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?CreateShareLinkCampaignsResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function createShareLink(string $campaignId, ?array $options = null): ?CreateShareLinkCampaignsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "campaigns/{$campaignId}/share-link",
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
                return CreateShareLinkCampaignsResponse::fromJson($json);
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
     * Saves a version of the email as a new ready variation, for example a copy you want to take in another direction. Provide blocks or html (not both). Footerless blocks get the company's default footer, as on Update campaign. Labels are assigned in order (V1, V2, ...); a variation with parentVariationId is labeled as its branch (V2.1, V2.2, ...). Labels are never reused, even after a discard.
     *
     * Example:
     * ```php
     * $client->campaigns->createVariation(
     *     'campaignId',
     *     new CreateVariationCampaignsRequest([
     *         'name' => 'name',
     *     ]),
     * );
     * ```
     *
     * @param string $campaignId Campaign ID
     * @param CreateVariationCampaignsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?EmailVariationResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function createVariation(string $campaignId, CreateVariationCampaignsRequest $request, ?array $options = null): ?EmailVariationResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "campaigns/{$campaignId}/variations",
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
                return EmailVariationResponse::fromJson($json);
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
     * Permanently deletes a campaign. Active campaigns (sending, scheduled, or paused) must be cancelled first, and a live in-app campaign must be stopped first. Deleting an in-app campaign also deletes the messages it delivered.
     *
     * Example:
     * ```php
     * $client->campaigns->delete(
     *     'campaignId',
     * );
     * ```
     *
     * @param string $campaignId Campaign ID
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?DeleteCampaignsResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function delete(string $campaignId, ?array $options = null): ?DeleteCampaignsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "campaigns/{$campaignId}",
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
                return DeleteCampaignsResponse::fromJson($json);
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
     * Permanently removes a conversion goal from the campaign.
     *
     * Example:
     * ```php
     * $client->campaigns->deleteGoal(
     *     'campaignId',
     *     'goalId',
     * );
     * ```
     *
     * @param string $campaignId
     * @param string $goalId
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?DeleteGoalCampaignsResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function deleteGoal(string $campaignId, string $goalId, ?array $options = null): ?DeleteGoalCampaignsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "campaigns/{$campaignId}/goals/{$goalId}",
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
                return DeleteGoalCampaignsResponse::fromJson($json);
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
     * Discards a variation. It leaves the list and its branches move up to its parent; Restore variation undoes this. Needs the campaigns:write scope, not campaigns:delete.
     *
     * Example:
     * ```php
     * $client->campaigns->discardVariation(
     *     'campaignId',
     *     'variationId',
     * );
     * ```
     *
     * @param string $campaignId Campaign ID
     * @param string $variationId Variation ID
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?DiscardVariationCampaignsResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function discardVariation(string $campaignId, string $variationId, ?array $options = null): ?DiscardVariationCampaignsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "campaigns/{$campaignId}/variations/{$variationId}",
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
                return DiscardVariationCampaignsResponse::fromJson($json);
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
     * Creates a draft copy of a campaign. Optionally copies the campaign's A/B test or duplicates a single variant as a plain campaign.
     *
     * Example:
     * ```php
     * $client->campaigns->duplicate(
     *     'campaignId',
     *     new DuplicateCampaignsRequest([]),
     * );
     * ```
     *
     * @param string $campaignId Campaign ID
     * @param DuplicateCampaignsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?DuplicateCampaignsResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function duplicate(string $campaignId, DuplicateCampaignsRequest $request = new DuplicateCampaignsRequest(), ?array $options = null): ?DuplicateCampaignsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "campaigns/{$campaignId}/duplicate",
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
                return DuplicateCampaignsResponse::fromJson($json);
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
     * Changes one ready variation with AI and saves the result over it, like an edit in the editor. The prompt says what to change, in any language. With sectionIds, only those top-level blocks change; a whole-variation edit may also give the variation its own emailTheme and fontFamily. Runs synchronously and can take up to a minute. The campaign email does not change; use Use variation for that.
     *
     * Example:
     * ```php
     * $client->campaigns->editVariation(
     *     'campaignId',
     *     'variationId',
     *     new EditVariationCampaignsRequest([
     *         'prompt' => 'Make the hero dark and the headline punchier',
     *     ]),
     * );
     * ```
     *
     * @param string $campaignId Campaign ID
     * @param string $variationId Variation ID
     * @param EditVariationCampaignsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?EditVariationCampaignsResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function editVariation(string $campaignId, string $variationId, EditVariationCampaignsRequest $request, ?array $options = null): ?EditVariationCampaignsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "campaigns/{$campaignId}/variations/{$variationId}/edit",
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
                return EditVariationCampaignsResponse::fromJson($json);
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
     * Starts generating 1 to 4 variations with AI and returns them at once with status generating. Each one takes its own direction planned from your prompt, so they differ from each other; style sets how far they move. Generation runs in the background; poll List variations or Get variation until each is ready or failed (a variation still generating after 10 minutes is reported as failed). An email can have up to 8 variations generating at once. The source is the email's saved content, or the variation in parentVariationId, which must be ready. The campaign email itself does not change.
     *
     * Example:
     * ```php
     * $client->campaigns->generateVariations(
     *     'campaignId',
     *     new GenerateVariationsCampaignsRequest([
     *         'prompt' => 'Three versions that are shorter and warmer',
     *     ]),
     * );
     * ```
     *
     * @param string $campaignId Campaign ID
     * @param GenerateVariationsCampaignsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?GenerateVariationsCampaignsResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function generateVariations(string $campaignId, GenerateVariationsCampaignsRequest $request, ?array $options = null): ?GenerateVariationsCampaignsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "campaigns/{$campaignId}/variations/generate",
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
                return GenerateVariationsCampaignsResponse::fromJson($json);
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
     * Generates 1 to 4 alternative versions of selected sections (top-level blocks) of the email or of one variation, and returns them without saving anything. Each option holds replacement blocks that keep the selected blocks' ids; apply one by swapping those blocks into the variation's blocks and calling Update variation. Changes the AI makes outside the selected sections are dropped. Runs synchronously and can take up to a minute.
     *
     * Example:
     * ```php
     * $client->campaigns->generateVariationSectionOptions(
     *     'campaignId',
     *     new GenerateVariationSectionOptionsCampaignsRequest([
     *         'prompt' => 'prompt',
     *         'sectionIds' => [
     *             'sectionIds',
     *         ],
     *     ]),
     * );
     * ```
     *
     * @param string $campaignId Campaign ID
     * @param GenerateVariationSectionOptionsCampaignsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?GenerateVariationSectionOptionsCampaignsResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function generateVariationSectionOptions(string $campaignId, GenerateVariationSectionOptionsCampaignsRequest $request, ?array $options = null): ?GenerateVariationSectionOptionsCampaignsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "campaigns/{$campaignId}/variations/section-options",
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
                return GenerateVariationSectionOptionsCampaignsResponse::fromJson($json);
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
     * Returns one campaign with its email blocks, campaign data, reply-to profile, and schedule timestamps. Poll this to follow a campaign held in waiting_approval: on approval the status returns to scheduled (or sending, if the scheduled time already passed), and on rejection it becomes rejected with reviewer feedback in rejectionComment. It moves to waiting_reply while a reviewer waits for the workspace owner to answer a question in the dashboard chat.
     *
     * Example:
     * ```php
     * $client->campaigns->get(
     *     'campaignId',
     * );
     * ```
     *
     * @param string $campaignId Campaign ID
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?GetCampaignsResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function get(string $campaignId, ?array $options = null): ?GetCampaignsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "campaigns/{$campaignId}",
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
                return GetCampaignsResponse::fromJson($json);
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
     * Resolves the campaign's stored targeting into named lists and segments and returns a recipient count computed at read time. When audience.isUnset is true the campaign has no targeting and scheduling sends to every active subscriber.
     *
     * Example:
     * ```php
     * $client->campaigns->getAudience(
     *     'campaignId',
     * );
     * ```
     *
     * @param string $campaignId Campaign ID
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?GetAudienceCampaignsResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function getAudience(string $campaignId, ?array $options = null): ?GetAudienceCampaignsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "campaigns/{$campaignId}/audience",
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
                return GetAudienceCampaignsResponse::fromJson($json);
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
     * Alias for /metrics/campaigns/{campaignId}/conditional-blocks. Your key needs the campaigns:read scope.
     *
     * Example:
     * ```php
     * $client->campaigns->getConditionalBlockStatsAlias(
     *     'campaignId',
     *     new GetConditionalBlockStatsAliasCampaignsRequest([]),
     * );
     * ```
     *
     * @param string $campaignId Campaign ID
     * @param GetConditionalBlockStatsAliasCampaignsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?GetConditionalBlockStatsAliasCampaignsResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function getConditionalBlockStatsAlias(string $campaignId, GetConditionalBlockStatsAliasCampaignsRequest $request = new GetConditionalBlockStatsAliasCampaignsRequest(), ?array $options = null): ?GetConditionalBlockStatsAliasCampaignsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->abTestVariantId != null) {
            $query['abTestVariantId'] = $request->abTestVariantId;
        }
        if ($request->end != null) {
            $query['end'] = JsonSerializer::serializeDateTime($request->end);
        }
        if ($request->goalId != null) {
            $query['goalId'] = $request->goalId;
        }
        if ($request->includeMachineEngagement != null) {
            $query['includeMachineEngagement'] = $request->includeMachineEngagement;
        }
        if ($request->period != null) {
            $query['period'] = $request->period;
        }
        if ($request->start != null) {
            $query['start'] = JsonSerializer::serializeDateTime($request->start);
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "campaigns/{$campaignId}/conditional-blocks",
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
                return GetConditionalBlockStatsAliasCampaignsResponse::fromJson($json);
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
     * Returns one variation, including its status while it generates. Discarded variations are not found.
     *
     * Example:
     * ```php
     * $client->campaigns->getVariation(
     *     'campaignId',
     *     'variationId',
     * );
     * ```
     *
     * @param string $campaignId Campaign ID
     * @param string $variationId Variation ID
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?EmailVariationResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function getVariation(string $campaignId, string $variationId, ?array $options = null): ?EmailVariationResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "campaigns/{$campaignId}/variations/{$variationId}",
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
                return EmailVariationResponse::fromJson($json);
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
     * Lists campaigns for the authenticated company, optionally filtered by status or label. Each item includes delivery pacing (sendTimeOptimization, sendTimeWindowHours, spreadOverHours, sendInRecipientTimezone, scheduledTimezone) and the recipient cap (maxRecipients) so a company-wide STO audit does not need one getCampaign call each. STO is campaign-only; sequences use sendingWindow.
     *
     * Example:
     * ```php
     * $client->campaigns->list(
     *     new ListCampaignsRequest([]),
     * );
     * ```
     *
     * @param ListCampaignsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?ListCampaignsResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function list(ListCampaignsRequest $request = new ListCampaignsRequest(), ?array $options = null): ?ListCampaignsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->label != null) {
            $query['label'] = $request->label;
        }
        if ($request->limit != null) {
            $query['limit'] = $request->limit;
        }
        if ($request->offset != null) {
            $query['offset'] = $request->offset;
        }
        if ($request->page != null) {
            $query['page'] = $request->page;
        }
        if ($request->status != null) {
            $query['status'] = $request->status;
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "campaigns",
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
                return ListCampaignsResponse::fromJson($json);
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
     * Alias for /metrics/campaigns/{campaignId}/conditional-blocks/{blockId}/subscribers. Your key needs the analytics:read scope.
     *
     * Example:
     * ```php
     * $client->campaigns->listConditionalBlockSubscribersAlias(
     *     'campaignId',
     *     'blockId',
     *     new ListConditionalBlockSubscribersAliasCampaignsRequest([
     *         'branch' => ListConditionalBlockSubscribersAliasCampaignsRequestBranch::If_->value,
     *     ]),
     * );
     * ```
     *
     * @param string $campaignId Campaign ID
     * @param string $blockId Conditional block ID
     * @param ListConditionalBlockSubscribersAliasCampaignsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?ListConditionalBlockSubscribersAliasCampaignsResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function listConditionalBlockSubscribersAlias(string $campaignId, string $blockId, ListConditionalBlockSubscribersAliasCampaignsRequest $request, ?array $options = null): ?ListConditionalBlockSubscribersAliasCampaignsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        $query['branch'] = $request->branch;
        if ($request->abTestVariantId != null) {
            $query['abTestVariantId'] = $request->abTestVariantId;
        }
        if ($request->end != null) {
            $query['end'] = JsonSerializer::serializeDateTime($request->end);
        }
        if ($request->goalId != null) {
            $query['goalId'] = $request->goalId;
        }
        if ($request->includeMachineEngagement != null) {
            $query['includeMachineEngagement'] = $request->includeMachineEngagement;
        }
        if ($request->limit != null) {
            $query['limit'] = $request->limit;
        }
        if ($request->page != null) {
            $query['page'] = $request->page;
        }
        if ($request->period != null) {
            $query['period'] = $request->period;
        }
        if ($request->start != null) {
            $query['start'] = JsonSerializer::serializeDateTime($request->start);
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "campaigns/{$campaignId}/conditional-blocks/{$blockId}/subscribers",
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
                return ListConditionalBlockSubscribersAliasCampaignsResponse::fromJson($json);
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
     * Lists campaign-specific goals in goals and automatically applied Settings goals in companyGoals. Both include inactive goals. Company-wide goals keep their open/click attribution window and are managed in Settings. SMS campaigns are not supported.
     *
     * Example:
     * ```php
     * $client->campaigns->listGoals(
     *     'campaignId',
     * );
     * ```
     *
     * @param string $campaignId
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?ListGoalsCampaignsResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function listGoals(string $campaignId, ?array $options = null): ?ListGoalsCampaignsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "campaigns/{$campaignId}/goals",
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
                return ListGoalsCampaignsResponse::fromJson($json);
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
     * Lists the campaign email's variations, oldest first. Variations are alternative versions of the email that you compare side by side on the editor canvas; the campaign keeps sending its email until you use one. Discarded variations are not listed. Each variation's parentId points at the nearest variation it descends from that has not been discarded. Email campaigns only.
     *
     * Example:
     * ```php
     * $client->campaigns->listVariations(
     *     'campaignId',
     * );
     * ```
     *
     * @param string $campaignId Campaign ID
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?ListVariationsCampaignsResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function listVariations(string $campaignId, ?array $options = null): ?ListVariationsCampaignsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "campaigns/{$campaignId}/variations",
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
                return ListVariationsCampaignsResponse::fromJson($json);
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
     * Pauses a campaign that is currently sending. In-progress chunk workers stop and remaining recipients are held until resume.
     *
     * Example:
     * ```php
     * $client->campaigns->pause(
     *     'campaignId',
     * );
     * ```
     *
     * @param string $campaignId Campaign ID
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?PauseCampaignsResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function pause(string $campaignId, ?array $options = null): ?PauseCampaignsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "campaigns/{$campaignId}/pause",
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
                return PauseCampaignsResponse::fromJson($json);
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
     * Preview the per-recipient lists that a campaign computes from campaign data.
     *
     * Example:
     * ```php
     * $client->campaigns->previewComputedData(
     *     'campaignId',
     *     new PreviewComputedDataCampaignsRequest([
     *         'subscriber' => new PreviewComputedDataCampaignsRequestSubscriber([
     *             'customAttributes' => [
     *                 'interests' => [
     *                     "theatre",
     *                     "arts",
     *                 ],
     *                 'region' => "Auckland",
     *             ],
     *             'email' => 'anna@example.com',
     *         ]),
     *     ]),
     * );
     * ```
     *
     * @param string $campaignId Campaign ID
     * @param PreviewComputedDataCampaignsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?PreviewComputedDataCampaignsResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function previewComputedData(string $campaignId, PreviewComputedDataCampaignsRequest $request = new PreviewComputedDataCampaignsRequest(), ?array $options = null): ?PreviewComputedDataCampaignsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "campaigns/{$campaignId}/preview-computed-data",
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
                return PreviewComputedDataCampaignsResponse::fromJson($json);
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
     * Publishes a sent email campaign to the public newsletter archive. Imported historical campaigns (status sent) are listed under their original send date. The issue's URL slug is created from the subject on first publish and reused when you republish. Idempotent. Sent email campaigns with a send date only; drafts, scheduled, recurring or RSS templates, cancelled, rejected and non-email campaigns return 400. Requires the campaigns:write scope.
     *
     * Example:
     * ```php
     * $client->campaigns->publishToPublicArchive(
     *     'campaignId',
     * );
     * ```
     *
     * @param string $campaignId Campaign ID
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?PublishToPublicArchiveCampaignsResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function publishToPublicArchive(string $campaignId, ?array $options = null): ?PublishToPublicArchiveCampaignsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "campaigns/{$campaignId}/public-archive",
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
                return PublishToPublicArchiveCampaignsResponse::fromJson($json);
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
     * Render a campaign to the exact email-safe HTML that would be sent, for embedding a visual preview. Read-only: this never sends or modifies anything, and uses POST only so personalization input can travel in a request body.
     *
     * Example:
     * ```php
     * $client->campaigns->render(
     *     'campaignId',
     *     new RenderCampaignsRequest([
     *         'body' => new RenderEmailRequest([]),
     *     ]),
     * );
     * ```
     *
     * @param string $campaignId Campaign ID
     * @param RenderCampaignsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?RenderEmailResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function render(string $campaignId, RenderCampaignsRequest $request, ?array $options = null): ?RenderEmailResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "campaigns/{$campaignId}/render",
                    method: HttpMethod::POST,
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
                return RenderEmailResponse::fromJson($json);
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
     * Creates a draft that resends a sent campaign to everyone in the same audience who didn't open it. Reuses the original audience plus a "didn't open this campaign" rule. Only available 6 hours after the campaign finishes sending, and never for imported already-sent campaigns, which have no opens in Sequenzy. The draft must be scheduled or sent separately. Every audience format stores excludedCampaignOpenerIds that manual additions cannot override, preserving inherited exclusions on repeated resends. Audience membership is evaluated live. Recreate older drafts missing this metadata from the original campaign and review before scheduling.
     *
     * Example:
     * ```php
     * $client->campaigns->resendToNonOpeners(
     *     'campaignId',
     * );
     * ```
     *
     * @param string $campaignId Campaign ID
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?ResendToNonOpenersCampaignsResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function resendToNonOpeners(string $campaignId, ?array $options = null): ?ResendToNonOpenersCampaignsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "campaigns/{$campaignId}/resend-to-non-openers",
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
                return ResendToNonOpenersCampaignsResponse::fromJson($json);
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
     * Brings back a discarded variation with its label, and moves its branches back under it. Restoring a variation that is not discarded returns it unchanged.
     *
     * Example:
     * ```php
     * $client->campaigns->restoreVariation(
     *     'campaignId',
     *     'variationId',
     * );
     * ```
     *
     * @param string $campaignId Campaign ID
     * @param string $variationId Variation ID
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?EmailVariationResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function restoreVariation(string $campaignId, string $variationId, ?array $options = null): ?EmailVariationResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "campaigns/{$campaignId}/variations/{$variationId}/restore",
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
                return EmailVariationResponse::fromJson($json);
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
     * Resumes a paused campaign. Sending continues with remaining recipients, including A/B test phases when the campaign has a linked test.
     *
     * Example:
     * ```php
     * $client->campaigns->resume(
     *     'campaignId',
     *     new ResumeCampaignsRequest([]),
     * );
     * ```
     *
     * @param string $campaignId Campaign ID
     * @param ResumeCampaignsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?ResumeCampaignsResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function resume(string $campaignId, ResumeCampaignsRequest $request = new ResumeCampaignsRequest(), ?array $options = null): ?ResumeCampaignsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "campaigns/{$campaignId}/resume",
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
                return ResumeCampaignsResponse::fromJson($json);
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
     * Revokes the campaign's public view-in-browser link. The shared URL returns 404 immediately; sharing again later mints a different URL. Returns revoked=false when no link was active.
     *
     * Example:
     * ```php
     * $client->campaigns->revokeShareLink(
     *     'campaignId',
     * );
     * ```
     *
     * @param string $campaignId Campaign ID
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?RevokeShareLinkCampaignsResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function revokeShareLink(string $campaignId, ?array $options = null): ?RevokeShareLinkCampaignsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "campaigns/{$campaignId}/share-link",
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
                return RevokeShareLinkCampaignsResponse::fromJson($json);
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
     * Converts a campaign's non-trivial audience rules (custom filters, multi-list or multi-segment rules, invertible exclusions, and resend non-opener exclusions) into a saved dynamic segment. Refuses trivial audiences (all active subscribers, a single list, or a single existing segment) and exclusions whose operators cannot be inverted losslessly. Manual contact additions and removals are omitted. Requires campaigns:read and segments:write.
     *
     * Example:
     * ```php
     * $client->campaigns->saveAudienceAsSegment(
     *     'campaignId',
     *     new SaveAudienceAsSegmentCampaignsRequest([]),
     * );
     * ```
     *
     * @param string $campaignId Campaign ID
     * @param SaveAudienceAsSegmentCampaignsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?SaveAudienceAsSegmentCampaignsResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function saveAudienceAsSegment(string $campaignId, SaveAudienceAsSegmentCampaignsRequest $request = new SaveAudienceAsSegmentCampaignsRequest(), ?array $options = null): ?SaveAudienceAsSegmentCampaignsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "campaigns/{$campaignId}/save-segment",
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
                return SaveAudienceAsSegmentCampaignsResponse::fromJson($json);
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
     * Schedules a draft or already scheduled campaign for a future send time. Requires a verified sending domain. Campaigns that require safety review are held in waiting_approval and scheduled after a reviewer approves them. A waiting_approval result is a normal 200 outcome and is most common on new accounts and recently registered sending domains; retrying the schedule call does not clear the hold, so branch on campaign.status and poll GET /campaigns/{campaignId} instead. See https://docs.sequenzy.com/concepts/campaigns#safety-review
     *
     * Example:
     * ```php
     * $client->campaigns->schedule(
     *     'campaignId',
     *     new ScheduleCampaignsRequest([
     *         'scheduledAt' => new DateTime('2024-01-15T09:30:00Z'),
     *         'targetLists' => [
     *             'type' => "all",
     *         ],
     *     ]),
     * );
     * ```
     *
     * @param string $campaignId Campaign ID
     * @param ScheduleCampaignsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?ScheduleCampaignsResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function schedule(string $campaignId, ScheduleCampaignsRequest $request, ?array $options = null): ?ScheduleCampaignsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "campaigns/{$campaignId}/schedule",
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
                return ScheduleCampaignsResponse::fromJson($json);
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
     * Queues a draft campaign (or a campaign scheduled more than 60 seconds in the future) for immediate delivery. Requires campaigns:send and a verified sending domain. Campaigns that require safety review return 200 with campaign.status set to waiting_approval. Returns 409 ALREADY_QUEUED if the campaign is already scheduled within 60 seconds or sending.
     *
     * Example:
     * ```php
     * $client->campaigns->send(
     *     'campaignId',
     *     new SendCampaignsRequest([]),
     * );
     * ```
     *
     * @param string $campaignId Campaign ID
     * @param SendCampaignsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?SendCampaignsResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function send(string $campaignId, SendCampaignsRequest $request = new SendCampaignsRequest(), ?array $options = null): ?SendCampaignsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "campaigns/{$campaignId}/send",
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
                return SendCampaignsResponse::fromJson($json);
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
     * Queues a test send for a campaign and returns a durable email send ID for delivery-status inspection.
     *
     * Example:
     * ```php
     * $client->campaigns->sendTest(
     *     'campaignId',
     *     new SendTestCampaignsRequest([
     *         'to' => 'to',
     *     ]),
     * );
     * ```
     *
     * @param string $campaignId Campaign ID
     * @param SendTestCampaignsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?SendTestCampaignsResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function sendTest(string $campaignId, SendTestCampaignsRequest $request, ?array $options = null): ?SendTestCampaignsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "campaigns/{$campaignId}/test",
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
                return SendTestCampaignsResponse::fromJson($json);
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
     * Removes the campaign from the public newsletter archive. The page returns 404 once the CDN cache expires, within 60 seconds. The issue's URL slug is kept, so publishing again restores the same URL. Idempotent. Requires the campaigns:write scope.
     *
     * Example:
     * ```php
     * $client->campaigns->unpublishFromPublicArchive(
     *     'campaignId',
     * );
     * ```
     *
     * @param string $campaignId Campaign ID
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?UnpublishFromPublicArchiveCampaignsResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function unpublishFromPublicArchive(string $campaignId, ?array $options = null): ?UnpublishFromPublicArchiveCampaignsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "campaigns/{$campaignId}/public-archive",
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
                return UnpublishFromPublicArchiveCampaignsResponse::fromJson($json);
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
     * Removes the pending send for a scheduled campaign and returns it to an editable draft. Recurrence is stopped, and the campaign can be edited and scheduled again.
     *
     * Example:
     * ```php
     * $client->campaigns->unschedule(
     *     'campaignId',
     * );
     * ```
     *
     * @param string $campaignId Campaign ID
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?UnscheduleCampaignsResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function unschedule(string $campaignId, ?array $options = null): ?UnscheduleCampaignsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "campaigns/{$campaignId}/unschedule",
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
                return UnscheduleCampaignsResponse::fromJson($json);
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
     * Update a draft campaign's name, labels, content, audience, From/Reply-To settings, campaign personalization data, or delivery pacing (sendTimeOptimization and sendTimeWindowHours). A paused campaign accepts only the content fields (subject, previewText or preheaderText, html, blocks, emailPreset), so a mistake found mid-send can be fixed without cancelling; any other field returns 400 and nothing is saved. On resume, recipients not yet sent the campaign get the updated email; emails already sent do not change. Translations are sent as saved, and the response warns when the email has any. A paused campaign with an A/B test cannot be edited, and an update that loses a race with a resume returns 409 without saving. Campaigns in any other status return 400. Direct addresses create profiles when needed. Send Time Optimization is campaign-only; sequences use sendingWindow. Marketer account keys must choose existing sender and Reply-To profiles; requests requiring new profiles return 400 before creating profiles, labels, or campaign/sequence changes, including nested steps and branches.
     *
     * Example:
     * ```php
     * $client->campaigns->update(
     *     'campaignId',
     *     new UpdateCampaignsRequest([
     *         'subject' => 'A quick update',
     *     ]),
     * );
     * ```
     *
     * @param string $campaignId Campaign ID
     * @param UpdateCampaignsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?UpdateCampaignsResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function update(string $campaignId, UpdateCampaignsRequest $request = new UpdateCampaignsRequest(), ?array $options = null): ?UpdateCampaignsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "campaigns/{$campaignId}",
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
                return UpdateCampaignsResponse::fromJson($json);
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
     * Replaces the editable configuration for an existing email-campaign goal. SMS campaigns are not supported.
     *
     * Example:
     * ```php
     * $client->campaigns->updateGoal(
     *     'campaignId',
     *     'goalId',
     *     new UpdateGoalCampaignsRequest([
     *         'body' => new CampaignGoalInput([]),
     *     ]),
     * );
     * ```
     *
     * @param string $campaignId
     * @param string $goalId
     * @param UpdateGoalCampaignsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?UpdateGoalCampaignsResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function updateGoal(string $campaignId, string $goalId, UpdateGoalCampaignsRequest $request, ?array $options = null): ?UpdateGoalCampaignsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "campaigns/{$campaignId}/goals/{$goalId}",
                    method: HttpMethod::PATCH,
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
                return UpdateGoalCampaignsResponse::fromJson($json);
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
     * Renames a variation or replaces its content. Content (blocks, html, subject, previewText) can only change once the variation is ready. Provide at least one field.
     *
     * Example:
     * ```php
     * $client->campaigns->updateVariation(
     *     'campaignId',
     *     'variationId',
     *     new UpdateVariationCampaignsRequest([]),
     * );
     * ```
     *
     * @param string $campaignId Campaign ID
     * @param string $variationId Variation ID
     * @param UpdateVariationCampaignsRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?EmailVariationResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function updateVariation(string $campaignId, string $variationId, UpdateVariationCampaignsRequest $request = new UpdateVariationCampaignsRequest(), ?array $options = null): ?EmailVariationResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "campaigns/{$campaignId}/variations/{$variationId}",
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
                return EmailVariationResponse::fromJson($json);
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
     * Copies a ready variation into the campaign email (blocks, and the subject, preview text, theme and font when the variation has its own). If the email's current content is not already a variation, it is saved first as a new variation named "Before {label}" and returned as savedPrevious, so nothing is lost. When the variation has its own look, the other variations that follow the email's look keep the one it had. Draft campaigns only. Translations are re-derived from the new content.
     *
     * Example:
     * ```php
     * $client->campaigns->useVariation(
     *     'campaignId',
     *     'variationId',
     * );
     * ```
     *
     * @param string $campaignId Campaign ID
     * @param string $variationId Variation ID
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?UseVariationCampaignsResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function useVariation(string $campaignId, string $variationId, ?array $options = null): ?UseVariationCampaignsResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "campaigns/{$campaignId}/variations/{$variationId}/use",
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
                return UseVariationCampaignsResponse::fromJson($json);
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
