<?php

namespace Sequenzy\Sequences;

use Psr\Http\Client\ClientInterface;
use Sequenzy\Core\Client\RawClient;
use Sequenzy\Sequences\Requests\ApplyDraftSequencesRequest;
use Sequenzy\Sequences\Types\ApplyDraftSequencesResponse;
use Sequenzy\Exceptions\SequenzyException;
use Sequenzy\Exceptions\SequenzyApiException;
use Sequenzy\Core\Json\JsonApiRequest;
use Sequenzy\Environments;
use Sequenzy\Core\Client\HttpMethod;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;
use Sequenzy\Sequences\Types\ArchiveSequencesResponse;
use Sequenzy\Sequences\Types\CancelAudienceEnrollmentSequencesResponse;
use Sequenzy\Sequences\Requests\SequenceEnrollmentCancelRequest;
use Sequenzy\Types\SequenceEnrollmentCancelResponse;
use Sequenzy\Sequences\Requests\CheckStepSequencesRequest;
use Sequenzy\Types\CheckEmailResponse;
use Sequenzy\Sequences\Requests\ConfigureInboundWebhookSequencesRequest;
use Sequenzy\Sequences\Types\ConfigureInboundWebhookSequencesResponse;
use Sequenzy\Sequences\Requests\SequenceCreateRequest;
use Sequenzy\Types\SequenceCreateResponse;
use Sequenzy\Sequences\Requests\CreateDraftSequencesRequest;
use Sequenzy\Sequences\Types\CreateDraftSequencesResponse;
use Sequenzy\Sequences\Requests\CreateFromExampleSequencesRequest;
use Sequenzy\Sequences\Types\CreateFromExampleSequencesResponse;
use Sequenzy\Sequences\Requests\CreateFromTemplateSequencesRequest;
use Sequenzy\Sequences\Types\CreateFromTemplateSequencesResponse;
use Sequenzy\Sequences\Requests\CreateGoalSequencesRequest;
use Sequenzy\Sequences\Types\CreateGoalSequencesResponse;
use Sequenzy\Sequences\Types\DeleteSequencesResponse;
use Sequenzy\Sequences\Types\DeleteGoalSequencesResponse;
use Sequenzy\Types\SequenceRecurringEnrollmentResponse;
use Sequenzy\Types\SequenceActionResponse;
use Sequenzy\Sequences\Types\DiscardDraftSequencesResponse;
use Sequenzy\Sequences\Types\DiscardEmailVariationSequencesResponse;
use Sequenzy\Sequences\Requests\DuplicateSequencesRequest;
use Sequenzy\Sequences\Types\DuplicateSequencesResponse;
use Sequenzy\Sequences\Requests\EditEmailsSequencesRequest;
use Sequenzy\Sequences\Types\EditEmailsSequencesResponse;
use Sequenzy\Sequences\Requests\EnrollAudienceSequencesRequest;
use Sequenzy\Sequences\Types\EnrollAudienceSequencesResponse;
use Sequenzy\Sequences\Requests\EnrollSubscribersInSequencesRequest;
use Sequenzy\Sequences\Types\EnrollSubscribersInSequencesResponse;
use Sequenzy\Sequences\Requests\EstimateAudienceEnrollmentSequencesRequest;
use Sequenzy\Sequences\Types\EstimateAudienceEnrollmentSequencesResponse;
use Sequenzy\Sequences\Requests\GenerateSequencesRequest;
use Sequenzy\Sequences\Types\GenerateSequencesResponse;
use Sequenzy\Sequences\Requests\GenerateEmailVariationsSequencesRequest;
use Sequenzy\Sequences\Types\GenerateEmailVariationsSequencesResponse;
use Sequenzy\Sequences\Types\GetSequencesResponse;
use Sequenzy\Sequences\Types\GetAudienceEnrollmentSequencesResponse;
use Sequenzy\Sequences\Requests\GetConditionalBlockOverviewAliasSequencesRequest;
use Sequenzy\Sequences\Types\GetConditionalBlockOverviewAliasSequencesResponse;
use Sequenzy\Core\Json\JsonSerializer;
use Sequenzy\Sequences\Requests\GetDefinitionSequencesRequest;
use Sequenzy\Sequences\Types\GetDefinitionSequencesResponse;
use Sequenzy\Sequences\Requests\GetDefinitionByIdSequencesRequest;
use Sequenzy\Sequences\Types\GetDefinitionByIdSequencesResponse;
use Sequenzy\Sequences\Requests\GetDraftSequencesRequest;
use Sequenzy\Sequences\Types\GetDraftSequencesResponse;
use Sequenzy\Types\SequenceEnrollmentGetResponse;
use Sequenzy\Types\SequenceEnrollmentRealignJobResponse;
use Sequenzy\Sequences\Types\GetInboundWebhookSequencesResponse;
use Sequenzy\Sequences\Requests\GetOutcomesAliasSequencesRequest;
use Sequenzy\Sequences\Types\GetOutcomesAliasSequencesResponse;
use Sequenzy\Sequences\Requests\GetStatsSequencesRequest;
use Sequenzy\Sequences\Types\GetStatsSequencesResponse;
use Sequenzy\Sequences\Requests\GetStepConditionalBlockStatsAliasSequencesRequest;
use Sequenzy\Sequences\Types\GetStepConditionalBlockStatsAliasSequencesResponse;
use Sequenzy\Types\SequenceTestRunResponse;
use Sequenzy\Sequences\Requests\GetVersionSequencesRequest;
use Sequenzy\Sequences\Types\GetVersionSequencesResponse;
use Sequenzy\Sequences\Requests\ListSequencesRequest;
use Sequenzy\Sequences\Types\ListSequencesResponse;
use Sequenzy\Sequences\Requests\ListAudienceEnrollmentsSequencesRequest;
use Sequenzy\Sequences\Types\ListAudienceEnrollmentsSequencesResponse;
use Sequenzy\Sequences\Requests\ListDraftsSequencesRequest;
use Sequenzy\Sequences\Types\ListDraftsSequencesResponse;
use Sequenzy\Sequences\Types\ListEmailVariationsSequencesResponse;
use Sequenzy\Sequences\Requests\ListEnrollmentsSequencesRequest;
use Sequenzy\Types\SequenceEnrollmentListResponse;
use Sequenzy\Sequences\Types\ListGoalsSequencesResponse;
use Sequenzy\Sequences\Requests\ListPathSubscribersAliasSequencesRequest;
use Sequenzy\Sequences\Types\ListPathSubscribersAliasSequencesResponse;
use Sequenzy\Sequences\Requests\ListStepConditionalBlockSubscribersAliasSequencesRequest;
use Sequenzy\Sequences\Types\ListStepConditionalBlockSubscribersAliasSequencesResponse;
use Sequenzy\Sequences\Requests\ListTemplatesSequencesRequest;
use Sequenzy\Sequences\Types\ListTemplatesSequencesResponse;
use Sequenzy\Sequences\Requests\ListVersionsSequencesRequest;
use Sequenzy\Sequences\Types\ListVersionsSequencesResponse;
use Sequenzy\Sequences\Requests\SequenceEnrollmentMoveRequest;
use Sequenzy\Types\SequenceEnrollmentMoveResponse;
use Sequenzy\Sequences\Requests\SequenceEnrollmentPauseRequest;
use Sequenzy\Types\SequenceEnrollmentPauseResponse;
use Sequenzy\Sequences\Requests\PreviewFromExampleSequencesRequest;
use Sequenzy\Sequences\Types\PreviewFromExampleSequencesResponse;
use Sequenzy\Sequences\Requests\PushDefinitionSequencesRequest;
use Sequenzy\Types\SequenceDefinitionPushResult;
use Sequenzy\Sequences\Requests\SequenceEnrollmentRealignRequest;
use Sequenzy\Types\SequenceEnrollmentRealignResponse;
use Sequenzy\Sequences\Requests\RenderStepSequencesRequest;
use Sequenzy\Types\RenderEmailResponse;
use Sequenzy\Sequences\Requests\RestoreVersionSequencesRequest;
use Sequenzy\Sequences\Types\RestoreVersionSequencesResponse;
use Sequenzy\Sequences\Requests\SequenceEnrollmentResumeRequest;
use Sequenzy\Types\SequenceEnrollmentResumeResponse;
use Sequenzy\Sequences\Types\RotateInboundWebhookSecretSequencesResponse;
use Sequenzy\Sequences\Requests\SendTestEmailSequencesRequest;
use Sequenzy\Sequences\Types\SendTestEmailSequencesResponse;
use Sequenzy\Sequences\Requests\SetRecurringEnrollmentSequencesRequest;
use Sequenzy\Sequences\Requests\SimulateSequencesRequest;
use Sequenzy\Sequences\Types\SimulateSequencesResponse;
use Sequenzy\Sequences\Requests\StartTestRunSequencesRequest;
use Sequenzy\Sequences\Types\UnarchiveSequencesResponse;
use Sequenzy\Sequences\Types\UndiscardDraftSequencesResponse;
use Sequenzy\Sequences\Requests\SequenceUpdateRequest;
use Sequenzy\Sequences\Types\UpdateSequencesResponse;
use Sequenzy\Sequences\Requests\UpdateDraftSequencesRequest;
use Sequenzy\Sequences\Types\UpdateDraftSequencesResponse;
use Sequenzy\Sequences\Requests\UpdateGoalSequencesRequest;
use Sequenzy\Sequences\Types\UpdateGoalSequencesResponse;
use Sequenzy\Sequences\Requests\UseEmailVariationSequencesRequest;
use Sequenzy\Sequences\Types\UseEmailVariationSequencesResponse;

class SequencesClient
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
     * Applies an open sequence draft to the live sequence and records a new sealed version. Pass dryRun: true to preview live-contact impact, three-way auto-merges, and conflicts without mutating live. Active sequences require confirmLiveChange: true. Conflicting live edits require overwriteConflicts: true (or rebasing the draft first).
     *
     * Example:
     * ```php
     * $client->sequences->applyDraft(
     *     'sequenceId',
     *     'draftId',
     *     new ApplyDraftSequencesRequest([]),
     * );
     * ```
     *
     * @param string $sequenceId
     * @param string $draftId
     * @param ApplyDraftSequencesRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?ApplyDraftSequencesResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function applyDraft(string $sequenceId, string $draftId, ApplyDraftSequencesRequest $request = new ApplyDraftSequencesRequest(), ?array $options = null): ?ApplyDraftSequencesResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/{$sequenceId}/drafts/{$draftId}/apply",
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
                return ApplyDraftSequencesResponse::fromJson($json);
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
     * Archives a sequence and stops new enrollments.
     *
     * Example:
     * ```php
     * $client->sequences->archive(
     *     'sequenceId',
     * );
     * ```
     *
     * @param string $sequenceId
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?ArchiveSequencesResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function archive(string $sequenceId, ?array $options = null): ?ArchiveSequencesResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/{$sequenceId}/archive",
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
                return ArchiveSequencesResponse::fromJson($json);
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
     * Cancels a queued run immediately or asks a running run to stop after the batch it is currently enrolling. Contacts already enrolled stay in the sequence.
     *
     * Example:
     * ```php
     * $client->sequences->cancelAudienceEnrollment(
     *     'sequenceId',
     *     'runId',
     * );
     * ```
     *
     * @param string $sequenceId Sequence ID.
     * @param string $runId Audience enrollment run ID.
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?CancelAudienceEnrollmentSequencesResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function cancelAudienceEnrollment(string $sequenceId, string $runId, ?array $options = null): ?CancelAudienceEnrollmentSequencesResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/{$sequenceId}/audience-enrollments/{$runId}/cancel",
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
                return CancelAudienceEnrollmentSequencesResponse::fromJson($json);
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
     * Cancels active, waiting, or paused enrollments in one sequence. Target every enrollment with cancelAll, a batch with subscriberIds, one contact with subscriberId, or matching stored entry event property values with fieldValues. Bulk cancellation is capped at 1000 enrollments per request; repeat the request while remainingCount is above zero.
     *
     * Example:
     * ```php
     * $client->sequences->cancelEnrollments(
     *     'sequenceId',
     *     new SequenceEnrollmentCancelRequest([
     *         'cancelAll' => true,
     *         'dryRun' => false,
     *         'reason' => 'Lifecycle cutover',
     *     ]),
     * );
     * ```
     *
     * @param string $sequenceId Sequence ID
     * @param SequenceEnrollmentCancelRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?SequenceEnrollmentCancelResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function cancelEnrollments(string $sequenceId, SequenceEnrollmentCancelRequest $request = new SequenceEnrollmentCancelRequest(), ?array $options = null): ?SequenceEnrollmentCancelResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/{$sequenceId}/enrollments/cancel",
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
                return SequenceEnrollmentCancelResponse::fromJson($json);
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
     * Run the pre-send email check on a saved sequence email step: the same rules as the editor's email checker, plus live verification of every link and image, including links in every A/B variant and translation unless variantId or locale pins one version. Read-only: this never sends or modifies anything, and uses POST only so personalization input can travel in a request body.
     *
     * Example:
     * ```php
     * $client->sequences->checkStep(
     *     'sequenceId',
     *     'nodeId',
     *     new CheckStepSequencesRequest([
     *         'body' => new CheckEmailRequest([]),
     *     ]),
     * );
     * ```
     *
     * @param string $sequenceId Sequence ID
     * @param string $nodeId Email step node ID
     * @param CheckStepSequencesRequest $request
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
    public function checkStep(string $sequenceId, string $nodeId, CheckStepSequencesRequest $request, ?array $options = null): ?CheckEmailResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/{$sequenceId}/nodes/{$nodeId}/check",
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
     * Creates or updates the endpoint attached to an inbound_webhook trigger. On first setup, omitted fields use catalog/custom integration defaults; on later calls, omitted fields keep their saved values. Use null to clear a saved mapping or sample.
     *
     * Example:
     * ```php
     * $client->sequences->configureInboundWebhook(
     *     'sequenceId',
     *     new ConfigureInboundWebhookSequencesRequest([]),
     * );
     * ```
     *
     * @param string $sequenceId
     * @param ConfigureInboundWebhookSequencesRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?ConfigureInboundWebhookSequencesResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function configureInboundWebhook(string $sequenceId, ConfigureInboundWebhookSequencesRequest $request = new ConfigureInboundWebhookSequencesRequest(), ?array $options = null): ?ConfigureInboundWebhookSequencesResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/{$sequenceId}/inbound-webhook",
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
                return ConfigureInboundWebhookSequencesResponse::fromJson($json);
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
     * Creates a draft automation sequence using AI-generated content, explicit email/action steps, or a blank trigger-to-completion graph when both are omitted. Email steps written as blocks start on your brand, with the saved AI style's theme and font (or your company font), a logo when the format is branded, and your default footer when the blocks have none. Steps sent as HTML are stored as sent. Discount action steps dynamically generate Stripe or Shopify codes that later emails can reference with discount merge tags. Marketer account keys must choose existing sender and Reply-To profiles; requests requiring new profiles return 400 before creating profiles, labels, or campaign/sequence changes, including nested steps and branches.
     *
     * Example:
     * ```php
     * $client->sequences->create(
     *     new SequenceCreateRequest([
     *         'name' => 'Cancellation feedback',
     *     ]),
     * );
     * ```
     *
     * @param SequenceCreateRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?SequenceCreateResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function create(SequenceCreateRequest $request, ?array $options = null): ?SequenceCreateResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences",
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
                return SequenceCreateResponse::fromJson($json);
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
     * Stages proposed changes on a dashboard-managed sequence without mutating the live sequence or affecting enrolled contacts. Returns a reviewUrl (?draft=<draftId>) for visual review and comparison in the dashboard. Pass either definition (readable or raw format, preserving step IDs) or fromLive: true.
     *
     * Example:
     * ```php
     * $client->sequences->createDraft(
     *     'sequenceId',
     *     new CreateDraftSequencesRequest([]),
     * );
     * ```
     *
     * @param string $sequenceId
     * @param CreateDraftSequencesRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?CreateDraftSequencesResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function createDraft(string $sequenceId, CreateDraftSequencesRequest $request = new CreateDraftSequencesRequest(), ?array $options = null): ?CreateDraftSequencesResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/{$sequenceId}/drafts",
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
                return CreateDraftSequencesResponse::fromJson($json);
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
     * Clones a public sequence from the Sequenzy email gallery into a draft sequence for your company. The draft keeps the example's trigger family and send timing, up to 12 emails (the first 12 unless `stepNumbers` picks which), and AI then writes every email in your brand in the background (usually 30 to 60 seconds). Poll [Get Sequence](/api-reference/sequences/get) until `enrichmentStatus` is `complete`. The sequence sends nothing until you enable it. Every successful call creates another sequence, so do not retry after a success. Requires `sequences:write`.
     *
     * Example:
     * ```php
     * $client->sequences->createFromExample(
     *     new CreateFromExampleSequencesRequest([]),
     * );
     * ```
     *
     * @param CreateFromExampleSequencesRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?CreateFromExampleSequencesResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function createFromExample(CreateFromExampleSequencesRequest $request = new CreateFromExampleSequencesRequest(), ?array $options = null): ?CreateFromExampleSequencesResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/from-example",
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
                return CreateFromExampleSequencesResponse::fromJson($json);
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
     * Creates a draft sequence from a template returned by List Sequence Templates, exactly as the dashboard does. Push-first templates start with a branch on whether the contact is reachable by push (an active device on a platform with APNs, FCM or web push set up); those contacts get push and in-app, everyone else gets email. Waits land between 09:00 and 21:00 in each contact's own timezone, email steps respect the company frequency cap when the template enables it, the template's continue condition becomes the stop condition, and its attribution goal is created on the sequence. Email steps are written by AI in the background; push and in-app copy comes from the template. Every successful call creates another sequence. Requires `sequences:write`.
     *
     * Example:
     * ```php
     * $client->sequences->createFromTemplate(
     *     new CreateFromTemplateSequencesRequest([
     *         'templateId' => 'templateId',
     *     ]),
     * );
     * ```
     *
     * @param CreateFromTemplateSequencesRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?CreateFromTemplateSequencesResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function createFromTemplate(CreateFromTemplateSequencesRequest $request, ?array $options = null): ?CreateFromTemplateSequencesResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/from-template",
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
                return CreateFromTemplateSequencesResponse::fromJson($json);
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
     * Creates a conversion goal for an event, subscriber attribute change, or applied tag.
     *
     * Example:
     * ```php
     * $client->sequences->createGoal(
     *     'sequenceId',
     *     new CreateGoalSequencesRequest([]),
     * );
     * ```
     *
     * @param string $sequenceId
     * @param CreateGoalSequencesRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?CreateGoalSequencesResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function createGoal(string $sequenceId, CreateGoalSequencesRequest $request = new CreateGoalSequencesRequest(), ?array $options = null): ?CreateGoalSequencesResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/{$sequenceId}/goals",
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
                return CreateGoalSequencesResponse::fromJson($json);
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
     * Deletes a sequence and its steps. Contacts still in it are removed and get none of its remaining steps; `contactsInSequence` says how many.
     *
     * Example:
     * ```php
     * $client->sequences->delete(
     *     'sequenceId',
     * );
     * ```
     *
     * @param string $sequenceId Sequence ID
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?DeleteSequencesResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function delete(string $sequenceId, ?array $options = null): ?DeleteSequencesResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/{$sequenceId}",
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
                return DeleteSequencesResponse::fromJson($json);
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
     * Permanently removes a conversion goal from the sequence.
     *
     * Example:
     * ```php
     * $client->sequences->deleteGoal(
     *     'sequenceId',
     *     'goalId',
     * );
     * ```
     *
     * @param string $sequenceId
     * @param string $goalId
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?DeleteGoalSequencesResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function deleteGoal(string $sequenceId, string $goalId, ?array $options = null): ?DeleteGoalSequencesResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/{$sequenceId}/goals/{$goalId}",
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
                return DeleteGoalSequencesResponse::fromJson($json);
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
     * Stops future runs. Runs already started and contacts already enrolled are not affected. Removing a schedule that does not exist succeeds. Requires `sequences:write`.
     *
     * Example:
     * ```php
     * $client->sequences->deleteRecurringEnrollment(
     *     'sequenceId',
     * );
     * ```
     *
     * @param string $sequenceId Sequence ID.
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?SequenceRecurringEnrollmentResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function deleteRecurringEnrollment(string $sequenceId, ?array $options = null): ?SequenceRecurringEnrollmentResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/{$sequenceId}/recurring-enrollment",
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
                return SequenceRecurringEnrollmentResponse::fromJson($json);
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
     * Pauses a sequence, blocks new enrollments, and holds workflow execution until the sequence is enabled again.
     *
     * Example:
     * ```php
     * $client->sequences->disable(
     *     'sequenceId',
     * );
     * ```
     *
     * @param string $sequenceId Sequence ID
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?SequenceActionResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function disable(string $sequenceId, ?array $options = null): ?SequenceActionResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/{$sequenceId}/disable",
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
                return SequenceActionResponse::fromJson($json);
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
     * Discards an open draft without mutating the live sequence. Repeating on an already discarded draft returns the discarded draft.
     *
     * Example:
     * ```php
     * $client->sequences->discardDraft(
     *     'sequenceId',
     *     'draftId',
     * );
     * ```
     *
     * @param string $sequenceId
     * @param string $draftId
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?DiscardDraftSequencesResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function discardDraft(string $sequenceId, string $draftId, ?array $options = null): ?DiscardDraftSequencesResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/{$sequenceId}/drafts/{$draftId}/discard",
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
                return DiscardDraftSequencesResponse::fromJson($json);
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
     * Discards a variation. It is no longer listed; the email does not change.
     *
     * Example:
     * ```php
     * $client->sequences->discardEmailVariation(
     *     'sequenceId',
     *     'emailId',
     *     'variationId',
     * );
     * ```
     *
     * @param string $sequenceId Sequence ID
     * @param string $emailId The email's ID, the emailId of its step from Get Sequence
     * @param string $variationId Variation ID
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?DiscardEmailVariationSequencesResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function discardEmailVariation(string $sequenceId, string $emailId, string $variationId, ?array $options = null): ?DiscardEmailVariationSequencesResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/{$sequenceId}/emails/{$emailId}/variations/{$variationId}",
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
                return DiscardEmailVariationSequencesResponse::fromJson($json);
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
     * Creates an independent draft copy of the sequence graph, email templates, localizations, and sequence A/B tests. Pass targetCompanyId with a personal API key to duplicate into another workspace where you have edit access. Cross-workspace copies clear workspace-specific fields (sender/reply profiles, fromName, replyTo, replyToName, ccEmails, bccEmails, labelIds, list/segment stop conditions, migration metadata, sourceInboundWebhookId, discount planIds, list/segment/sequence/goal IDs and cached display names, and workspace-scoped email block filters or catalog product selections), convert list-scoped contact_added triggers to manual, and remap tag IDs by name when a matching tag exists in the target workspace.
     *
     * Example:
     * ```php
     * $client->sequences->duplicate(
     *     'sequenceId',
     *     new DuplicateSequencesRequest([]),
     * );
     * ```
     *
     * @param string $sequenceId
     * @param DuplicateSequencesRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?DuplicateSequencesResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function duplicate(string $sequenceId, DuplicateSequencesRequest $request = new DuplicateSequencesRequest(), ?array $options = null): ?DuplicateSequencesResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/{$sequenceId}/duplicate",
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
                return DuplicateSequencesResponse::fromJson($json);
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
     * Changes a sequence's emails with AI in one request, like the Emails view in the sequence editor. The prompt says what to change, in any language. Without emailIds the prompt decides which emails change, every email unless it names some. A look change is made identical across the emails it restyles, down to each kind of block's style. A prompt asking to make emails look like one of them copies that email's style exactly, without AI. A request for design variations ("make a few variations of email 1") returns 400; use Generate Sequence Email Variations instead. Each email succeeds or fails on its own; changed emails are saved unless dryRun is true. An email written in HTML is edited as HTML. A/B test steps and steps without an email are skipped. Runs synchronously; one request edits up to 12 emails. An email saved elsewhere while the AI worked is not overwritten (saved false with an error).
     *
     * Example:
     * ```php
     * $client->sequences->editEmails(
     *     'sequenceId',
     *     new EditEmailsSequencesRequest([
     *         'prompt' => 'Make the background cream and remove the header',
     *     ]),
     * );
     * ```
     *
     * @param string $sequenceId Sequence ID
     * @param EditEmailsSequencesRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?EditEmailsSequencesResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function editEmails(string $sequenceId, EditEmailsSequencesRequest $request, ?array $options = null): ?EditEmailsSequencesResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/{$sequenceId}/emails/edit",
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
                return EditEmailsSequencesResponse::fromJson($json);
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
     * Activates a sequence and opens it for new enrollments. Activation enforces the same readiness checks returned by simulateSequence; invalid triggers, incomplete steps, disconnected graphs, and archived sequences are rejected without changing status. If it was paused, held subscribers continue from their current step and due waits are queued gradually.
     *
     * Example:
     * ```php
     * $client->sequences->enable(
     *     'sequenceId',
     * );
     * ```
     *
     * @param string $sequenceId Sequence ID
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?SequenceActionResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function enable(string $sequenceId, ?array $options = null): ?SequenceActionResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/{$sequenceId}/enable",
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
                return SequenceActionResponse::fromJson($json);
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
     * Starts a background run that enrolls every active contact matching the audience (everyone, lists, a segment, a filter, or rules) into the sequence, in batches, with no per-request cap. Contacts already active, waiting, or paused in the sequence are skipped; one_time sequences also skip contacts who completed or were cancelled before; unsubscribed and bounced contacts are never enrolled. Only one run per sequence can be queued or running at a time. The sequence must be enabled and accepting entrants. This is how a manual-trigger countdown sequence gets its audience; late enrollees skip the steps whose key date already passed.
     *
     * Example:
     * ```php
     * $client->sequences->enrollAudience(
     *     'sequenceId',
     *     new EnrollAudienceSequencesRequest([
     *         'audience' => new SequenceAudience([
     *             'type' => SequenceAudienceType::All->value,
     *         ]),
     *     ]),
     * );
     * ```
     *
     * @param string $sequenceId Sequence ID.
     * @param EnrollAudienceSequencesRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?EnrollAudienceSequencesResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function enrollAudience(string $sequenceId, EnrollAudienceSequencesRequest $request, ?array $options = null): ?EnrollAudienceSequencesResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/{$sequenceId}/enroll-audience",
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
                return EnrollAudienceSequencesResponse::fromJson($json);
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
     * Manually enrolls active subscribers into a sequence by email or subscriber ID, starting at the first step or a specific node.
     *
     * Example:
     * ```php
     * $client->sequences->enrollSubscribersIn(
     *     'sequenceId',
     *     new EnrollSubscribersInSequencesRequest([]),
     * );
     * ```
     *
     * @param string $sequenceId Sequence ID.
     * @param EnrollSubscribersInSequencesRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?EnrollSubscribersInSequencesResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function enrollSubscribersIn(string $sequenceId, EnrollSubscribersInSequencesRequest $request = new EnrollSubscribersInSequencesRequest(), ?array $options = null): ?EnrollSubscribersInSequencesResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/{$sequenceId}/enroll",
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
                return EnrollSubscribersInSequencesResponse::fromJson($json);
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
     * Counts the contacts matching an audience and how many of them would be enrolled. Contacts already in the sequence are skipped; one_time sequences also skip contacts who completed or were cancelled before. Nothing is changed.
     *
     * Example:
     * ```php
     * $client->sequences->estimateAudienceEnrollment(
     *     'sequenceId',
     *     new EstimateAudienceEnrollmentSequencesRequest([
     *         'audience' => new SequenceAudience([
     *             'type' => SequenceAudienceType::All->value,
     *         ]),
     *     ]),
     * );
     * ```
     *
     * @param string $sequenceId Sequence ID.
     * @param EstimateAudienceEnrollmentSequencesRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?EstimateAudienceEnrollmentSequencesResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function estimateAudienceEnrollment(string $sequenceId, EstimateAudienceEnrollmentSequencesRequest $request, ?array $options = null): ?EstimateAudienceEnrollmentSequencesResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/{$sequenceId}/enroll-audience/estimate",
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
                return EstimateAudienceEnrollmentSequencesResponse::fromJson($json);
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
     * Deprecated compatibility alias that creates and persists a disabled contact_added sequence draft from a goal. Use POST /sequences for new integrations.
     *
     * Example:
     * ```php
     * $client->sequences->generate(
     *     new GenerateSequencesRequest([
     *         'goal' => 'Onboard a new workspace admin',
     *     ]),
     * );
     * ```
     *
     * @param GenerateSequencesRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?GenerateSequencesResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function generate(GenerateSequencesRequest $request, ?array $options = null): ?GenerateSequencesResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "generate/sequence",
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
                return GenerateSequencesResponse::fromJson($json);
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
     * Starts designing 1 to 4 variations of one email of a sequence with AI, like "I like email 1, make a few variations" in the sequence editor's Emails view, and returns them at once with status generating. The source is the email's saved content. Generation runs in the background, usually under a minute; poll List Sequence Email Variations until each is ready or failed. The email does not change until you use one. An email can have up to 8 variations generating at once.
     *
     * Example:
     * ```php
     * $client->sequences->generateEmailVariations(
     *     'sequenceId',
     *     'emailId',
     *     new GenerateEmailVariationsSequencesRequest([
     *         'prompt' => 'A few bolder versions',
     *     ]),
     * );
     * ```
     *
     * @param string $sequenceId Sequence ID
     * @param string $emailId The email's ID, the emailId of its step from Get Sequence
     * @param GenerateEmailVariationsSequencesRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?GenerateEmailVariationsSequencesResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function generateEmailVariations(string $sequenceId, string $emailId, GenerateEmailVariationsSequencesRequest $request, ?array $options = null): ?GenerateEmailVariationsSequencesResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/{$sequenceId}/emails/{$emailId}/variations/generate",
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
                return GenerateEmailVariationsSequencesResponse::fromJson($json);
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
     * Returns sequence metadata, nodes, and editable email steps.
     *
     * Example:
     * ```php
     * $client->sequences->get(
     *     'sequenceId',
     * );
     * ```
     *
     * @param string $sequenceId Sequence ID
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?GetSequencesResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function get(string $sequenceId, ?array $options = null): ?GetSequencesResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/{$sequenceId}",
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
                return GetSequencesResponse::fromJson($json);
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
     * Status and counters of one audience enrollment run. Poll this while status is queued or running.
     *
     * Example:
     * ```php
     * $client->sequences->getAudienceEnrollment(
     *     'sequenceId',
     *     'runId',
     * );
     * ```
     *
     * @param string $sequenceId Sequence ID.
     * @param string $runId Audience enrollment run ID.
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?GetAudienceEnrollmentSequencesResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function getAudienceEnrollment(string $sequenceId, string $runId, ?array $options = null): ?GetAudienceEnrollmentSequencesResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/{$sequenceId}/audience-enrollments/{$runId}",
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
                return GetAudienceEnrollmentSequencesResponse::fromJson($json);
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
     * Alias for /metrics/sequences/{sequenceId}/conditional-blocks.
     *
     * Example:
     * ```php
     * $client->sequences->getConditionalBlockOverviewAlias(
     *     'sequenceId',
     *     new GetConditionalBlockOverviewAliasSequencesRequest([]),
     * );
     * ```
     *
     * @param string $sequenceId Sequence ID
     * @param GetConditionalBlockOverviewAliasSequencesRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?GetConditionalBlockOverviewAliasSequencesResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function getConditionalBlockOverviewAlias(string $sequenceId, GetConditionalBlockOverviewAliasSequencesRequest $request = new GetConditionalBlockOverviewAliasSequencesRequest(), ?array $options = null): ?GetConditionalBlockOverviewAliasSequencesResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->end != null) {
            $query['end'] = JsonSerializer::serializeDateTime($request->end);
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
                    path: "sequences/{$sequenceId}/conditional-blocks",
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
                return GetConditionalBlockOverviewAliasSequencesResponse::fromJson($json);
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
     * Opt-in sequences-as-code / GitOps endpoint: returns the sequence with this key as one definition document, in the readable format unless format=raw. For normal inspection and editing, use GET /api/v1/sequences/{sequenceId} instead. Pushing the document back unchanged changes nothing.
     *
     * Example:
     * ```php
     * $client->sequences->getDefinition(
     *     'key',
     *     new GetDefinitionSequencesRequest([]),
     * );
     * ```
     *
     * @param string $key
     * @param GetDefinitionSequencesRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?GetDefinitionSequencesResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function getDefinition(string $key, GetDefinitionSequencesRequest $request = new GetDefinitionSequencesRequest(), ?array $options = null): ?GetDefinitionSequencesResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->format != null) {
            $query['format'] = $request->format;
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/definitions/{$key}",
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
                return GetDefinitionSequencesResponse::fromJson($json);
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
     * Opt-in sequences-as-code / GitOps endpoint: returns any sequence as a definition document, including one with no key yet (its key is empty). Set a key and push it to adopt the sequence into sequences-as-code. For normal inspection and editing, use GET /api/v1/sequences/{sequenceId} instead.
     *
     * Example:
     * ```php
     * $client->sequences->getDefinitionById(
     *     'sequenceId',
     *     new GetDefinitionByIdSequencesRequest([]),
     * );
     * ```
     *
     * @param string $sequenceId
     * @param GetDefinitionByIdSequencesRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?GetDefinitionByIdSequencesResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function getDefinitionById(string $sequenceId, GetDefinitionByIdSequencesRequest $request = new GetDefinitionByIdSequencesRequest(), ?array $options = null): ?GetDefinitionByIdSequencesResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->draftId != null) {
            $query['draftId'] = $request->draftId;
        }
        if ($request->format != null) {
            $query['format'] = $request->format;
        }
        if ($request->includeIds != null) {
            $query['includeIds'] = $request->includeIds;
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/{$sequenceId}/definition",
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
                return GetDefinitionByIdSequencesResponse::fromJson($json);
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
     * Returns one sequence draft with its reviewUrl, editable definition (with step IDs), contributors, origin provenance, diff vs. live, and stale/conflict state.
     *
     * Example:
     * ```php
     * $client->sequences->getDraft(
     *     'sequenceId',
     *     'draftId',
     *     new GetDraftSequencesRequest([]),
     * );
     * ```
     *
     * @param string $sequenceId
     * @param string $draftId
     * @param GetDraftSequencesRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?GetDraftSequencesResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function getDraft(string $sequenceId, string $draftId, GetDraftSequencesRequest $request = new GetDraftSequencesRequest(), ?array $options = null): ?GetDraftSequencesResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->format != null) {
            $query['format'] = $request->format;
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/{$sequenceId}/drafts/{$draftId}",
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
                return GetDraftSequencesResponse::fromJson($json);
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
     * Reads one enrollment token, including how it entered, which branches it already took, and the bounded recorded graph walk from ClickHouse. Use this when list enrollments shows a completed token with enteredVia unknown or sitting on the completion node and you need to know why the first branch took its else path. Compared values are summaries (missing, empty, nonempty, equals_expected), never the raw field or event-property value. Legacy node-completion metadata that stored an unredacted evaluation reason is redacted on read. Check nodeHistoryTruncated and branchDecisionsTruncated before treating either history as complete.
     *
     * Example:
     * ```php
     * $client->sequences->getEnrollment(
     *     'sequenceId',
     *     'enrollmentId',
     * );
     * ```
     *
     * @param string $sequenceId Sequence ID
     * @param string $enrollmentId Enrollment token ID from list sequence enrollments (enrollmentId).
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?SequenceEnrollmentGetResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function getEnrollment(string $sequenceId, string $enrollmentId, ?array $options = null): ?SequenceEnrollmentGetResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/{$sequenceId}/enrollments/{$enrollmentId}",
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
                return SequenceEnrollmentGetResponse::fromJson($json);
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
     * Returns the state of an applied realignment job. When status is completed, result contains the bounded realignment result and any continuation cursor.
     *
     * Example:
     * ```php
     * $client->sequences->getEnrollmentRealignment(
     *     'sequenceId',
     *     'jobId',
     * );
     * ```
     *
     * @param string $sequenceId
     * @param string $jobId
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?SequenceEnrollmentRealignJobResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function getEnrollmentRealignment(string $sequenceId, string $jobId, ?array $options = null): ?SequenceEnrollmentRealignJobResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/{$sequenceId}/enrollments/realign-sending-window/jobs/{$jobId}",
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
                return SequenceEnrollmentRealignJobResponse::fromJson($json);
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
     * Returns the endpoint configuration attached to an inbound_webhook trigger.
     *
     * Example:
     * ```php
     * $client->sequences->getInboundWebhook(
     *     'sequenceId',
     * );
     * ```
     *
     * @param string $sequenceId
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?GetInboundWebhookSequencesResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function getInboundWebhook(string $sequenceId, ?array $options = null): ?GetInboundWebhookSequencesResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/{$sequenceId}/inbound-webhook",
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
                return GetInboundWebhookSequencesResponse::fromJson($json);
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
     * Alias for /metrics/sequences/{sequenceId}/outcomes. Your key needs the sequences:read scope.
     *
     * Example:
     * ```php
     * $client->sequences->getOutcomesAlias(
     *     'sequenceId',
     *     new GetOutcomesAliasSequencesRequest([]),
     * );
     * ```
     *
     * @param string $sequenceId Sequence ID
     * @param GetOutcomesAliasSequencesRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?GetOutcomesAliasSequencesResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function getOutcomesAlias(string $sequenceId, GetOutcomesAliasSequencesRequest $request = new GetOutcomesAliasSequencesRequest(), ?array $options = null): ?GetOutcomesAliasSequencesResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->conversionWindowDays != null) {
            $query['conversionWindowDays'] = $request->conversionWindowDays;
        }
        if ($request->end != null) {
            $query['end'] = JsonSerializer::serializeDateTime($request->end);
        }
        if ($request->eventName != null) {
            $query['eventName'] = $request->eventName;
        }
        if ($request->goalId != null) {
            $query['goalId'] = $request->goalId;
        }
        if ($request->nodeId != null) {
            $query['nodeId'] = $request->nodeId;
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
                    path: "sequences/{$sequenceId}/outcomes",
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
                return GetOutcomesAliasSequencesResponse::fromJson($json);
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
     * The schedule that re-enrolls an audience into a manual-trigger sequence, with a readable summary and the next run times. `recurringEnrollment` is null when the sequence has no schedule. Requires `sequences:read`.
     *
     * Example:
     * ```php
     * $client->sequences->getRecurringEnrollment(
     *     'sequenceId',
     * );
     * ```
     *
     * @param string $sequenceId Sequence ID.
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?SequenceRecurringEnrollmentResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function getRecurringEnrollment(string $sequenceId, ?array $options = null): ?SequenceRecurringEnrollmentResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/{$sequenceId}/recurring-enrollment",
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
                return SequenceRecurringEnrollmentResponse::fromJson($json);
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
     * Returns aggregated engagement metrics plus a live active/waiting enrollment breakdown by current node for a specific sequence. This is an alias for /metrics/sequences/{sequenceId}.
     *
     * Example:
     * ```php
     * $client->sequences->getStats(
     *     'sequenceId',
     *     new GetStatsSequencesRequest([]),
     * );
     * ```
     *
     * @param string $sequenceId Sequence ID
     * @param GetStatsSequencesRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?GetStatsSequencesResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function getStats(string $sequenceId, GetStatsSequencesRequest $request = new GetStatsSequencesRequest(), ?array $options = null): ?GetStatsSequencesResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->end != null) {
            $query['end'] = JsonSerializer::serializeDateTime($request->end);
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
                    path: "sequences/{$sequenceId}/stats",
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
                return GetStatsSequencesResponse::fromJson($json);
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
     * Alias for /metrics/sequences/{sequenceId}/steps/{nodeId}/conditional-blocks. Your key needs the sequences:read scope.
     *
     * Example:
     * ```php
     * $client->sequences->getStepConditionalBlockStatsAlias(
     *     'sequenceId',
     *     'nodeId',
     *     new GetStepConditionalBlockStatsAliasSequencesRequest([]),
     * );
     * ```
     *
     * @param string $sequenceId
     * @param string $nodeId
     * @param GetStepConditionalBlockStatsAliasSequencesRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?GetStepConditionalBlockStatsAliasSequencesResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function getStepConditionalBlockStatsAlias(string $sequenceId, string $nodeId, GetStepConditionalBlockStatsAliasSequencesRequest $request = new GetStepConditionalBlockStatsAliasSequencesRequest(), ?array $options = null): ?GetStepConditionalBlockStatsAliasSequencesResponse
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
                    path: "sequences/{$sequenceId}/steps/{$nodeId}/conditional-blocks",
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
                return GetStepConditionalBlockStatsAliasSequencesResponse::fromJson($json);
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
     * Read status and step logs for a same-company sequence test run. Requires sequences:read and subscribers:read.
     *
     * Example:
     * ```php
     * $client->sequences->getTestRun(
     *     'sequenceId',
     *     'runId',
     * );
     * ```
     *
     * @param string $sequenceId
     * @param string $runId
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?SequenceTestRunResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function getTestRun(string $sequenceId, string $runId, ?array $options = null): ?SequenceTestRunResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/{$sequenceId}/test-runs/{$runId}",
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
                return SequenceTestRunResponse::fromJson($json);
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
     * Returns a historical sequence version with its definition, versionUrl, contributors, origin provenance, parent baseline snapshot/emails, diff vs. its parent version, and diff vs. the current live sequence.
     *
     * Example:
     * ```php
     * $client->sequences->getVersion(
     *     'sequenceId',
     *     'versionId',
     *     new GetVersionSequencesRequest([]),
     * );
     * ```
     *
     * @param string $sequenceId
     * @param string $versionId
     * @param GetVersionSequencesRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?GetVersionSequencesResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function getVersion(string $sequenceId, string $versionId, GetVersionSequencesRequest $request = new GetVersionSequencesRequest(), ?array $options = null): ?GetVersionSequencesResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->format != null) {
            $query['format'] = $request->format;
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/{$sequenceId}/versions/{$versionId}",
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
                return GetVersionSequencesResponse::fromJson($json);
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
     * Returns matching automation sequences, newest first. Omit limit and offset to return all matches; either parameter enables pagination (default page size 50, capped at 100).
     *
     * Example:
     * ```php
     * $client->sequences->list(
     *     new ListSequencesRequest([]),
     * );
     * ```
     *
     * @param ListSequencesRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?ListSequencesResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function list(ListSequencesRequest $request = new ListSequencesRequest(), ?array $options = null): ?ListSequencesResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->label != null) {
            $query['label'] = $request->label;
        }
        if ($request->labels != null) {
            $query['labels'] = $request->labels;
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
        if ($request->search != null) {
            $query['search'] = $request->search;
        }
        if ($request->status != null) {
            $query['status'] = $request->status;
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences",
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
                return ListSequencesResponse::fromJson($json);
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
     * Recent audience enrollment runs for a sequence, newest first, with their status and counters.
     *
     * Example:
     * ```php
     * $client->sequences->listAudienceEnrollments(
     *     'sequenceId',
     *     new ListAudienceEnrollmentsSequencesRequest([]),
     * );
     * ```
     *
     * @param string $sequenceId Sequence ID.
     * @param ListAudienceEnrollmentsSequencesRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?ListAudienceEnrollmentsSequencesResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function listAudienceEnrollments(string $sequenceId, ListAudienceEnrollmentsSequencesRequest $request = new ListAudienceEnrollmentsSequencesRequest(), ?array $options = null): ?ListAudienceEnrollmentsSequencesResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->limit != null) {
            $query['limit'] = $request->limit;
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/{$sequenceId}/audience-enrollments",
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
                return ListAudienceEnrollmentsSequencesResponse::fromJson($json);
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
     * Lists proposed-changes drafts on a sequence (open drafts by default), including attribution, change summary, stale status, and dashboard reviewUrl.
     *
     * Example:
     * ```php
     * $client->sequences->listDrafts(
     *     'sequenceId',
     *     new ListDraftsSequencesRequest([]),
     * );
     * ```
     *
     * @param string $sequenceId
     * @param ListDraftsSequencesRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?ListDraftsSequencesResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function listDrafts(string $sequenceId, ListDraftsSequencesRequest $request = new ListDraftsSequencesRequest(), ?array $options = null): ?ListDraftsSequencesResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->includeDiscarded != null) {
            $query['includeDiscarded'] = $request->includeDiscarded;
        }
        if ($request->limit != null) {
            $query['limit'] = $request->limit;
        }
        if ($request->status != null) {
            $query['status'] = $request->status;
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/{$sequenceId}/drafts",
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
                return ListDraftsSequencesResponse::fromJson($json);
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
     * Lists the design variations of one email of a sequence, oldest first, with status (generating, ready, failed) and inUse (the email has exactly this content). Discarded variations are not listed. Poll this after Generate Sequence Email Variations until none is generating.
     *
     * Example:
     * ```php
     * $client->sequences->listEmailVariations(
     *     'sequenceId',
     *     'emailId',
     * );
     * ```
     *
     * @param string $sequenceId Sequence ID
     * @param string $emailId The email's ID, the emailId of its step from Get Sequence
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?ListEmailVariationsSequencesResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function listEmailVariations(string $sequenceId, string $emailId, ?array $options = null): ?ListEmailVariationsSequencesResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/{$sequenceId}/emails/{$emailId}/variations",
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
                return ListEmailVariationsSequencesResponse::fromJson($json);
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
     * Lists the individual contacts enrolled in one sequence, with the node each one is currently sitting on. Defaults to active, waiting, and paused enrollments, which is everyone still in the sequence. Use this when sequence stats give you enrollmentCounts and you need the actual subscribers behind a number.
     *
     * Example:
     * ```php
     * $client->sequences->listEnrollments(
     *     'sequenceId',
     *     new ListEnrollmentsSequencesRequest([
     *         'currentNodeId' => 'node_wave_1',
     *         'email' => 'customer@example.com',
     *         'status' => 'waiting',
     *         'subscriberId' => 'sub_abc123',
     *     ]),
     * );
     * ```
     *
     * @param string $sequenceId Sequence ID
     * @param ListEnrollmentsSequencesRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?SequenceEnrollmentListResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function listEnrollments(string $sequenceId, ListEnrollmentsSequencesRequest $request = new ListEnrollmentsSequencesRequest(), ?array $options = null): ?SequenceEnrollmentListResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->currentNodeId != null) {
            $query['currentNodeId'] = $request->currentNodeId;
        }
        if ($request->email != null) {
            $query['email'] = $request->email;
        }
        if ($request->limit != null) {
            $query['limit'] = $request->limit;
        }
        if ($request->offset != null) {
            $query['offset'] = $request->offset;
        }
        if ($request->sort != null) {
            $query['sort'] = $request->sort;
        }
        if ($request->status != null) {
            $query['status'] = $request->status;
        }
        if ($request->stopConditionMatch != null) {
            $query['stopConditionMatch'] = $request->stopConditionMatch;
        }
        if ($request->subscriberId != null) {
            $query['subscriberId'] = $request->subscriberId;
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/{$sequenceId}/enrollments",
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
                return SequenceEnrollmentListResponse::fromJson($json);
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
     * Lists the conversion goals configured for a sequence.
     *
     * Example:
     * ```php
     * $client->sequences->listGoals(
     *     'sequenceId',
     * );
     * ```
     *
     * @param string $sequenceId
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?ListGoalsSequencesResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function listGoals(string $sequenceId, ?array $options = null): ?ListGoalsSequencesResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/{$sequenceId}/goals",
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
                return ListGoalsSequencesResponse::fromJson($json);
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
     * Alias for /metrics/sequences/{sequenceId}/paths/{nodeId}/subscribers. Your key needs the analytics:read scope.
     *
     * Example:
     * ```php
     * $client->sequences->listPathSubscribersAlias(
     *     'sequenceId',
     *     'nodeId',
     *     new ListPathSubscribersAliasSequencesRequest([]),
     * );
     * ```
     *
     * @param string $sequenceId Sequence ID
     * @param string $nodeId Branch, condition, or step node ID
     * @param ListPathSubscribersAliasSequencesRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?ListPathSubscribersAliasSequencesResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function listPathSubscribersAlias(string $sequenceId, string $nodeId, ListPathSubscribersAliasSequencesRequest $request = new ListPathSubscribersAliasSequencesRequest(), ?array $options = null): ?ListPathSubscribersAliasSequencesResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->bucket != null) {
            $query['bucket'] = $request->bucket;
        }
        if ($request->conversionWindowDays != null) {
            $query['conversionWindowDays'] = $request->conversionWindowDays;
        }
        if ($request->end != null) {
            $query['end'] = JsonSerializer::serializeDateTime($request->end);
        }
        if ($request->eventName != null) {
            $query['eventName'] = $request->eventName;
        }
        if ($request->goalId != null) {
            $query['goalId'] = $request->goalId;
        }
        if ($request->limit != null) {
            $query['limit'] = $request->limit;
        }
        if ($request->page != null) {
            $query['page'] = $request->page;
        }
        if ($request->pathId != null) {
            $query['pathId'] = $request->pathId;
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
                    path: "sequences/{$sequenceId}/paths/{$nodeId}/subscribers",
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
                return ListPathSubscribersAliasSequencesResponse::fromJson($json);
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
     * Alias for /metrics/sequences/{sequenceId}/steps/{nodeId}/conditional-blocks/{blockId}/subscribers. Your key needs the analytics:read scope.
     *
     * Example:
     * ```php
     * $client->sequences->listStepConditionalBlockSubscribersAlias(
     *     'sequenceId',
     *     'nodeId',
     *     'blockId',
     *     new ListStepConditionalBlockSubscribersAliasSequencesRequest([
     *         'branch' => ListStepConditionalBlockSubscribersAliasSequencesRequestBranch::If_->value,
     *     ]),
     * );
     * ```
     *
     * @param string $sequenceId
     * @param string $nodeId
     * @param string $blockId
     * @param ListStepConditionalBlockSubscribersAliasSequencesRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?ListStepConditionalBlockSubscribersAliasSequencesResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function listStepConditionalBlockSubscribersAlias(string $sequenceId, string $nodeId, string $blockId, ListStepConditionalBlockSubscribersAliasSequencesRequest $request, ?array $options = null): ?ListStepConditionalBlockSubscribersAliasSequencesResponse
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
                    path: "sequences/{$sequenceId}/steps/{$nodeId}/conditional-blocks/{$blockId}/subscribers",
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
                return ListStepConditionalBlockSubscribersAliasSequencesResponse::fromJson($json);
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
     * Lists the ready-made sequence templates the dashboard offers, including push-first journeys for mobile apps. Filtered to the company's category (`websiteType` on the company) by default, with templates built for that category first and general ones after. Requires `sequences:read`.
     *
     * Example:
     * ```php
     * $client->sequences->listTemplates(
     *     new ListTemplatesSequencesRequest([]),
     * );
     * ```
     *
     * @param ListTemplatesSequencesRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?ListTemplatesSequencesResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function listTemplates(ListTemplatesSequencesRequest $request = new ListTemplatesSequencesRequest(), ?array $options = null): ?ListTemplatesSequencesResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->websiteType != null) {
            $query['websiteType'] = $request->websiteType;
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/templates",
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
                return ListTemplatesSequencesResponse::fromJson($json);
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
     * Lists recorded versions for a sequence newest first, including version numbers, authors, sources, timestamps, change summaries, and versionUrl (?version=<versionId>).
     *
     * Example:
     * ```php
     * $client->sequences->listVersions(
     *     'sequenceId',
     *     new ListVersionsSequencesRequest([]),
     * );
     * ```
     *
     * @param string $sequenceId
     * @param ListVersionsSequencesRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?ListVersionsSequencesResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function listVersions(string $sequenceId, ListVersionsSequencesRequest $request = new ListVersionsSequencesRequest(), ?array $options = null): ?ListVersionsSequencesResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->limit != null) {
            $query['limit'] = $request->limit;
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/{$sequenceId}/versions",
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
                return ListVersionsSequencesResponse::fromJson($json);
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
     * Releases a bounded batch of contacts off one sequence step and onto another, keeping their existing enrollment, entry event properties, and stop-condition snapshots. Moved contacts become active on the target step immediately. Defaults to a dry run; each call is capped at 500 and is never drained automatically, so repeat the request while remainingCount is above zero. Works while new enrollment is paused, because the contacts are already enrolled.
     *
     * Example:
     * ```php
     * $client->sequences->moveEnrollments(
     *     'sequenceId',
     *     new SequenceEnrollmentMoveRequest([
     *         'fromNodeId' => 'node_delay_2',
     *         'limit' => 180,
     *     ]),
     * );
     * ```
     *
     * @param string $sequenceId Sequence ID
     * @param SequenceEnrollmentMoveRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?SequenceEnrollmentMoveResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function moveEnrollments(string $sequenceId, SequenceEnrollmentMoveRequest $request, ?array $options = null): ?SequenceEnrollmentMoveResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/{$sequenceId}/enrollments/move",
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
                return SequenceEnrollmentMoveResponse::fromJson($json);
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
     * Stops new subscribers from entering an active sequence while current recipients continue through the sequence.
     *
     * Example:
     * ```php
     * $client->sequences->pauseEnrollments(
     *     'sequenceId',
     * );
     * ```
     *
     * @param string $sequenceId Sequence ID
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?SequenceActionResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function pauseEnrollments(string $sequenceId, ?array $options = null): ?SequenceActionResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/{$sequenceId}/pause-enrollments",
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
                return SequenceActionResponse::fromJson($json);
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
     * Holds specific contacts on the sequence step they are on. A paused enrollment gets no further steps, keeps its entry event properties and stop-condition snapshots, and still counts as enrolled, so the same contact cannot enter this sequence again while paused. Unsubscribes, bounces, and enrollment cancellation still end it. A wait-for-event step does not react while paused; an event that arrived meanwhile is picked up on resume. Applies immediately with no dry run. An enrollment whose current step is running at that moment is left alone with outcome in_progress; repeat the request shortly. To stop new contacts entering the whole sequence instead, use POST /sequences/{sequenceId}/pause-enrollments.
     *
     * Example:
     * ```php
     * $client->sequences->pauseSubscribers(
     *     'sequenceId',
     *     new SequenceEnrollmentPauseRequest([
     *         'emails' => [
     *             'ada@example.com',
     *         ],
     *         'reason' => 'Project blocked',
     *     ]),
     * );
     * ```
     *
     * @param string $sequenceId Sequence ID
     * @param SequenceEnrollmentPauseRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?SequenceEnrollmentPauseResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function pauseSubscribers(string $sequenceId, SequenceEnrollmentPauseRequest $request = new SequenceEnrollmentPauseRequest(), ?array $options = null): ?SequenceEnrollmentPauseResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/{$sequenceId}/enrollments/pause",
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
                return SequenceEnrollmentPauseResponse::fromJson($json);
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
     * Rewrites the first 3 emails of a public gallery sequence for your brand, or for another `website`, and returns them without creating anything. Emails that could not be written are counted in `failedEmailCount`; the call fails only when none could be written. Usually takes 10 to 30 seconds. Requires `sequences:write`.
     *
     * Example:
     * ```php
     * $client->sequences->previewFromExample(
     *     new PreviewFromExampleSequencesRequest([]),
     * );
     * ```
     *
     * @param PreviewFromExampleSequencesRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?PreviewFromExampleSequencesResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function previewFromExample(PreviewFromExampleSequencesRequest $request = new PreviewFromExampleSequencesRequest(), ?array $options = null): ?PreviewFromExampleSequencesResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/from-example/preview",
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
                return PreviewFromExampleSequencesResponse::fromJson($json);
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
     * Opt-in sequences-as-code / GitOps endpoint for syncing sequences owned as files in a git repository or CI pipeline. Do not use this endpoint for normal sequence creation or editing: use POST /api/v1/sequences and PUT /api/v1/sequences/{sequenceId} to create and edit dashboard-editable sequences. Creating a new sequence here defaults `managedBy` to `code`, which locks its steps, emails and settings as read-only in the dashboard while on/off, pause and test sends stay available; pass `managedBy: "dashboard"` if a pushed sequence should stay editable in the dashboard. Steps are matched by key: new keys are added, changed steps are updated in place, and missing steps are removed, with waiting contacts moved to the following step (or completed when nothing follows). A push never turns a sequence on or off or pauses it; new sequences start as drafts.
     *
     * Example:
     * ```php
     * $client->sequences->pushDefinition(
     *     'key',
     *     new PushDefinitionSequencesRequest([
     *         'body' => new SequenceDefinition([
     *             'name' => 'name',
     *             'steps' => [
     *                 new SequenceDefinitionStep([
     *                     'key' => 'key',
     *                 ]),
     *             ],
     *         ]),
     *     ]),
     * );
     * ```
     *
     * @param string $key
     * @param PushDefinitionSequencesRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?SequenceDefinitionPushResult
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function pushDefinition(string $key, PushDefinitionSequencesRequest $request, ?array $options = null): ?SequenceDefinitionPushResult
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->confirmLiveChange != null) {
            $query['confirmLiveChange'] = $request->confirmLiveChange;
        }
        if ($request->dryRun != null) {
            $query['dryRun'] = $request->dryRun;
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/definitions/{$key}",
                    method: HttpMethod::PUT,
                    query: $query,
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
                return SequenceDefinitionPushResult::fromJson($json);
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
     * Pulls waiting enrollments forward to the start of the sequence sending window on the day they are already scheduled for. Changing a sending window leaves existing waits alone, so a widened window never reaches contacts already parked on an email-bound delay step and a narrowed one defers them to the next allowed day. Sequence windows never advance SMS, webhooks, branches, or other non-email actions. A wait only ever moves earlier, never onto a different local day, and never before now. Nobody is cancelled or re-enrolled. Defaults to a synchronous dry run; set dryRun false to queue a background apply job, then poll its status endpoint. Each job is capped at 1000 enrollments; when the completed result has hasMore true, pass nextCursor as cursor on the next request.
     *
     * Example:
     * ```php
     * $client->sequences->realignEnrollments(
     *     'sequenceId',
     *     new SequenceEnrollmentRealignRequest([]),
     * );
     * ```
     *
     * @param string $sequenceId Sequence ID
     * @param SequenceEnrollmentRealignRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?SequenceEnrollmentRealignResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function realignEnrollments(string $sequenceId, SequenceEnrollmentRealignRequest $request = new SequenceEnrollmentRealignRequest(), ?array $options = null): ?SequenceEnrollmentRealignResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/{$sequenceId}/enrollments/realign-sending-window",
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
                return SequenceEnrollmentRealignResponse::fromJson($json);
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
     * Render one sequence email step to the exact email-safe HTML that would be sent, for embedding a visual preview. Read-only: this never sends or modifies anything, and uses POST only so personalization input can travel in a request body.
     *
     * Example:
     * ```php
     * $client->sequences->renderStep(
     *     'sequenceId',
     *     'nodeId',
     *     new RenderStepSequencesRequest([
     *         'body' => new RenderEmailRequest([]),
     *     ]),
     * );
     * ```
     *
     * @param string $sequenceId Sequence ID
     * @param string $nodeId Email step node ID
     * @param RenderStepSequencesRequest $request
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
    public function renderStep(string $sequenceId, string $nodeId, RenderStepSequencesRequest $request, ?array $options = null): ?RenderEmailResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/{$sequenceId}/nodes/{$nodeId}/render",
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
     * Restores a sequence to a previous version. Defaults to asDraft: true, creating a reviewable proposed-changes draft and returning reviewUrl. Pass asDraft: false (plus confirmLiveChange: true for active sequences) to apply immediately and record a new version.
     *
     * Example:
     * ```php
     * $client->sequences->restoreVersion(
     *     'sequenceId',
     *     'versionId',
     *     new RestoreVersionSequencesRequest([]),
     * );
     * ```
     *
     * @param string $sequenceId
     * @param string $versionId
     * @param RestoreVersionSequencesRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?RestoreVersionSequencesResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function restoreVersion(string $sequenceId, string $versionId, RestoreVersionSequencesRequest $request = new RestoreVersionSequencesRequest(), ?array $options = null): ?RestoreVersionSequencesResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/{$sequenceId}/versions/{$versionId}/restore",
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
                return RestoreVersionSequencesResponse::fromJson($json);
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
     * Reopens new enrollments for an active sequence whose enrollment gate was paused. Use enableSequence for a fully disabled sequence.
     *
     * Example:
     * ```php
     * $client->sequences->resumeEnrollments(
     *     'sequenceId',
     * );
     * ```
     *
     * @param string $sequenceId Sequence ID
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?SequenceActionResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function resumeEnrollments(string $sequenceId, ?array $options = null): ?SequenceActionResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/{$sequenceId}/resume-enrollments",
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
                return SequenceActionResponse::fromJson($json);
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
     * Continues paused contacts from the step they were paused on, with the status they had. Nothing restarts or is skipped. Waits keep their original wall-clock time, like a whole-sequence pause - a wait that ran out while paused continues right away, and one that has not still ends when it would have. Enrollments of the targeted contacts that are not paused are reported with outcome not_paused and left alone. When the sequence itself is disabled, sequenceRunning is false and the resumed contacts continue once it is enabled.
     *
     * Example:
     * ```php
     * $client->sequences->resumeSubscribers(
     *     'sequenceId',
     *     new SequenceEnrollmentResumeRequest([
     *         'emails' => [
     *             'ada@example.com',
     *         ],
     *     ]),
     * );
     * ```
     *
     * @param string $sequenceId Sequence ID
     * @param SequenceEnrollmentResumeRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?SequenceEnrollmentResumeResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function resumeSubscribers(string $sequenceId, SequenceEnrollmentResumeRequest $request = new SequenceEnrollmentResumeRequest(), ?array $options = null): ?SequenceEnrollmentResumeResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/{$sequenceId}/enrollments/resume",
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
                return SequenceEnrollmentResumeResponse::fromJson($json);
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
     * Immediately invalidates the previous URL and returns the replacement endpoint.
     *
     * Example:
     * ```php
     * $client->sequences->rotateInboundWebhookSecret(
     *     'sequenceId',
     * );
     * ```
     *
     * @param string $sequenceId
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?RotateInboundWebhookSecretSequencesResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function rotateInboundWebhookSecret(string $sequenceId, ?array $options = null): ?RotateInboundWebhookSecretSequencesResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/{$sequenceId}/inbound-webhook/rotate-secret",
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
                return RotateInboundWebhookSecretSequencesResponse::fromJson($json);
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
     * Queues a real test email for one saved action_email sequence step to one or more internal reviewers. action_ab_test steps are not supported; inspect their variants on the sequence detail emails[].abTest.variants payload. The sequence is not activated and no subscribers are enrolled. Returns one durable email send ID per recipient for delivery inspection.
     *
     * Example:
     * ```php
     * $client->sequences->sendTestEmail(
     *     'sequenceId',
     *     'nodeId',
     *     new SendTestEmailSequencesRequest([
     *         'recipients' => [
     *             'recipients',
     *         ],
     *     ]),
     * );
     * ```
     *
     * @param string $sequenceId Sequence ID containing the email step.
     * @param string $nodeId action_email step node ID returned by the sequence detail endpoint. Do not pass an action_ab_test node.
     * @param SendTestEmailSequencesRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?SendTestEmailSequencesResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function sendTestEmail(string $sequenceId, string $nodeId, SendTestEmailSequencesRequest $request, ?array $options = null): ?SendTestEmailSequencesResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/{$sequenceId}/nodes/{$nodeId}/test",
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
                return SendTestEmailSequencesResponse::fromJson($json);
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
     * Re-enrolls an audience into a manual-trigger sequence daily, on chosen weekdays, or on chosen days of the month (including the last day) at a time in an IANA timezone. Each run is an audience enrollment run with source `recurring`. Contacts who finished an earlier run enter again, contacts still in the sequence are skipped, one_time sequences never re-enroll anyone, and unsubscribed or bounced contacts never join. Nothing is enrolled until the first scheduled time. Occurrences while the sequence is paused, disabled or closed to new entrants are skipped, and a run that cannot start within 6 hours of its time is skipped (see `lastSkipReason`). A run waits while another audience enrollment is in progress. Replaces any existing schedule; an unchanged save keeps the pending next run. Changing the trigger away from manual switches the schedule off. Requires `sequences:write`.
     *
     * Example:
     * ```php
     * $client->sequences->setRecurringEnrollment(
     *     'sequenceId',
     *     new SetRecurringEnrollmentSequencesRequest([
     *         'audience' => new SequenceAudience([
     *             'type' => SequenceAudienceType::All->value,
     *         ]),
     *         'schedule' => new SequenceRecurringSchedule([
     *             'frequency' => SequenceRecurringScheduleFrequency::Daily->value,
     *             'time' => '10:00',
     *             'timezone' => 'Europe/London',
     *         ]),
     *     ]),
     * );
     * ```
     *
     * @param string $sequenceId Sequence ID.
     * @param SetRecurringEnrollmentSequencesRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?SequenceRecurringEnrollmentResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function setRecurringEnrollment(string $sequenceId, SetRecurringEnrollmentSequencesRequest $request, ?array $options = null): ?SequenceRecurringEnrollmentResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/{$sequenceId}/recurring-enrollment",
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
                return SequenceRecurringEnrollmentResponse::fromJson($json);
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
     * Dry-runs a sequence without sending mail or enrolling anyone. Activating does not auto-enroll anyone. Without a subscriber this reports who currently matches and activation readiness errors. Pass subscriberId or email to also walk that stored contact's branch path. Always requires both sequences:read and subscribers:read because results include contact samples.
     *
     * Example:
     * ```php
     * $client->sequences->simulate(
     *     'sequenceId',
     *     new SimulateSequencesRequest([]),
     * );
     * ```
     *
     * @param string $sequenceId Sequence ID
     * @param SimulateSequencesRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?SimulateSequencesResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function simulate(string $sequenceId, SimulateSequencesRequest $request = new SimulateSequencesRequest(), ?array $options = null): ?SimulateSequencesResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->email != null) {
            $query['email'] = $request->email;
        }
        if ($request->limit != null) {
            $query['limit'] = $request->limit;
        }
        if ($request->subscriberId != null) {
            $query['subscriberId'] = $request->subscriberId;
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/{$sequenceId}/simulate",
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
                return SimulateSequencesResponse::fromJson($json);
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
     * Runs real sequence actions for one active subscriber. Emails are marked as tests. Requires sequences:activate and subscribers:read. Does not enable the sequence or record a trigger event. Ordinary failure retries are disabled; stalled-job recovery can replay actions after worker loss. Completed side effects are not rolled back. Inspect before starting another run.
     *
     * Example:
     * ```php
     * $client->sequences->startTestRun(
     *     'sequenceId',
     *     new StartTestRunSequencesRequest([
     *         'subscriberId' => 'subscriberId',
     *     ]),
     * );
     * ```
     *
     * @param string $sequenceId
     * @param StartTestRunSequencesRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?SequenceTestRunResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function startTestRun(string $sequenceId, StartTestRunSequencesRequest $request, ?array $options = null): ?SequenceTestRunResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/{$sequenceId}/test-runs",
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
                return SequenceTestRunResponse::fromJson($json);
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
     * Restores an archived sequence as a disabled draft for review.
     *
     * Example:
     * ```php
     * $client->sequences->unarchive(
     *     'sequenceId',
     * );
     * ```
     *
     * @param string $sequenceId
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?UnarchiveSequencesResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function unarchive(string $sequenceId, ?array $options = null): ?UnarchiveSequencesResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/{$sequenceId}/unarchive",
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
                return UnarchiveSequencesResponse::fromJson($json);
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
     * Reopens a previously discarded sequence draft so it appears in active proposals again.
     *
     * Example:
     * ```php
     * $client->sequences->undiscardDraft(
     *     'sequenceId',
     *     'draftId',
     * );
     * ```
     *
     * @param string $sequenceId
     * @param string $draftId
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?UndiscardDraftSequencesResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function undiscardDraft(string $sequenceId, string $draftId, ?array $options = null): ?UndiscardDraftSequencesResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/{$sequenceId}/drafts/{$draftId}/undiscard",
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
                return UndiscardDraftSequencesResponse::fromJson($json);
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
     * Updates sequence settings and content, inserts linear or branching steps, or performs revision-guarded graph edits. Marketer account keys must choose existing sender and Reply-To profiles; requests requiring new profiles return 400 before creating profiles, labels, or campaign/sequence changes, including nested steps and branches.
     *
     * Example:
     * ```php
     * $client->sequences->update(
     *     'sequenceId',
     *     new SequenceUpdateRequest([
     *         'name' => 'Updated Welcome Sequence',
     *     ]),
     * );
     * ```
     *
     * @param string $sequenceId Sequence ID
     * @param SequenceUpdateRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?UpdateSequencesResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function update(string $sequenceId, SequenceUpdateRequest $request = new SequenceUpdateRequest(), ?array $options = null): ?UpdateSequencesResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/{$sequenceId}",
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
                return UpdateSequencesResponse::fromJson($json);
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
     * Updates an open sequence draft in place (preserving the same reviewUrl). Supports optimistic locking via expectedDraftVersion and three-way rebasing onto the latest live version via rebase: true.
     *
     * Example:
     * ```php
     * $client->sequences->updateDraft(
     *     'sequenceId',
     *     'draftId',
     *     new UpdateDraftSequencesRequest([]),
     * );
     * ```
     *
     * @param string $sequenceId
     * @param string $draftId
     * @param UpdateDraftSequencesRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?UpdateDraftSequencesResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function updateDraft(string $sequenceId, string $draftId, UpdateDraftSequencesRequest $request = new UpdateDraftSequencesRequest(), ?array $options = null): ?UpdateDraftSequencesResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/{$sequenceId}/drafts/{$draftId}",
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
                return UpdateDraftSequencesResponse::fromJson($json);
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
     * Replaces the editable configuration for an existing sequence goal.
     *
     * Example:
     * ```php
     * $client->sequences->updateGoal(
     *     'sequenceId',
     *     'goalId',
     *     new UpdateGoalSequencesRequest([
     *         'body' => new SequenceGoalInput([]),
     *     ]),
     * );
     * ```
     *
     * @param string $sequenceId
     * @param string $goalId
     * @param UpdateGoalSequencesRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?UpdateGoalSequencesResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function updateGoal(string $sequenceId, string $goalId, UpdateGoalSequencesRequest $request, ?array $options = null): ?UpdateGoalSequencesResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/{$sequenceId}/goals/{$goalId}",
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
                return UpdateGoalSequencesResponse::fromJson($json);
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
     * Saves a ready variation's design (blocks, theme and font) into the email, which keeps its own subject and preview text. With scope all, every other editable email of the sequence also takes its style exactly, without AI, keeping its own words. Each email saves on its own; one saved elsewhere since it was read is not overwritten (saved false with an error). Translations and A/B copy are re-derived. With dryRun nothing is saved.
     *
     * Example:
     * ```php
     * $client->sequences->useEmailVariation(
     *     'sequenceId',
     *     'emailId',
     *     'variationId',
     *     new UseEmailVariationSequencesRequest([]),
     * );
     * ```
     *
     * @param string $sequenceId Sequence ID
     * @param string $emailId The email's ID, the emailId of its step from Get Sequence
     * @param string $variationId Variation ID
     * @param UseEmailVariationSequencesRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?UseEmailVariationSequencesResponse
     * @throws SequenzyException
     * @throws SequenzyApiException
     */
    public function useEmailVariation(string $sequenceId, string $emailId, string $variationId, UseEmailVariationSequencesRequest $request = new UseEmailVariationSequencesRequest(), ?array $options = null): ?UseEmailVariationSequencesResponse
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "sequences/{$sequenceId}/emails/{$emailId}/variations/{$variationId}/use",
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
                return UseEmailVariationSequencesResponse::fromJson($json);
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
