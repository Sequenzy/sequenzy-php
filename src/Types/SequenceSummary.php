<?php

namespace Sequenzy\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Core\Types\ArrayType;
use DateTime;
use Sequenzy\Core\Types\Date;

class SequenceSummary extends JsonSerializableType
{
    /**
     * @var ?bool $acceptsNewEnrollments Whether new subscribers can enter the sequence right now.
     */
    #[JsonProperty('acceptsNewEnrollments')]
    public ?bool $acceptsNewEnrollments;

    /**
     * @var ?bool $activeSubscribersOnly Whether only active contacts can enter. When `false`, unsubscribed, bounced and not subscribed contacts still enter. Marketing emails are skipped for unsubscribed and bounced contacts, and for not subscribed contacts unless `sendToNotSubscribed` is `true`.
     */
    #[JsonProperty('activeSubscribersOnly')]
    public ?bool $activeSubscribersOnly;

    /**
     * @var ?SequenceAudienceAutoEnroll $audienceAutoEnroll
     */
    #[JsonProperty('audienceAutoEnroll')]
    public ?SequenceAudienceAutoEnroll $audienceAutoEnroll;

    /**
     * @var ?array<string> $bccEmails Email addresses blind-copied on every email this sequence sends.
     */
    #[JsonProperty('bccEmails'), ArrayType(['string'])]
    public ?array $bccEmails;

    /**
     * @var ?DateTime $createdAt
     */
    #[JsonProperty('createdAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $createdAt;

    /**
     * @var ?string $description
     */
    #[JsonProperty('description')]
    public ?string $description;

    /**
     * @var ?value-of<SequenceEffectiveStatus> $effectiveStatus
     */
    #[JsonProperty('effectiveStatus')]
    public ?string $effectiveStatus;

    /**
     * @var ?string $effectiveStatusSummary One plain-language sentence describing the run state, safe to show a user verbatim.
     */
    #[JsonProperty('effectiveStatusSummary')]
    public ?string $effectiveStatusSummary;

    /**
     * @var ?bool $enrollmentPaused Whether new enrollments are paused while current recipients continue.
     */
    #[JsonProperty('enrollmentPaused')]
    public ?bool $enrollmentPaused;

    /**
     * @var ?bool $frequencyCapEnabled Whether email steps respect the company frequency cap.
     */
    #[JsonProperty('frequencyCapEnabled')]
    public ?bool $frequencyCapEnabled;

    /**
     * @var ?string $fromEmail
     */
    #[JsonProperty('fromEmail')]
    public ?string $fromEmail;

    /**
     * @var ?string $fromName
     */
    #[JsonProperty('fromName')]
    public ?string $fromName;

    /**
     * @var ?string $id
     */
    #[JsonProperty('id')]
    public ?string $id;

    /**
     * @var ?string $key Your key for the sequence, set by a definition push. Null until one is pushed.
     */
    #[JsonProperty('key')]
    public ?string $key;

    /**
     * @var ?SequenceKeyDates $keyDates
     */
    #[JsonProperty('keyDates')]
    public ?SequenceKeyDates $keyDates;

    /**
     * @var ?array<string> $labelIds
     */
    #[JsonProperty('labelIds'), ArrayType(['string'])]
    public ?array $labelIds;

    /**
     * @var ?array<string> $labels
     */
    #[JsonProperty('labels'), ArrayType(['string'])]
    public ?array $labels;

    /**
     * @var ?value-of<SequenceSummaryManagedBy> $managedBy `code` when steps, emails and settings are owned through opt-in sequences-as-code / GitOps definition pushes and read-only in the dashboard. `dashboard` for normal dashboard-editable sequences.
     */
    #[JsonProperty('managedBy')]
    public ?string $managedBy;

    /**
     * @var ?string $name
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var ?DateTime $pausedAt
     */
    #[JsonProperty('pausedAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $pausedAt;

    /**
     * @var ?SequenceSummaryPausedByUser $pausedByUser
     */
    #[JsonProperty('pausedByUser')]
    public ?SequenceSummaryPausedByUser $pausedByUser;

    /**
     * @var ?string $pausedByUserId
     */
    #[JsonProperty('pausedByUserId')]
    public ?string $pausedByUserId;

    /**
     * @var ?string $pauseReason
     */
    #[JsonProperty('pauseReason')]
    public ?string $pauseReason;

    /**
     * @var ?string $pauseSource
     */
    #[JsonProperty('pauseSource')]
    public ?string $pauseSource;

    /**
     * @var ?bool $processesExistingEnrollments Whether subscribers already inside the sequence keep advancing and receiving steps.
     */
    #[JsonProperty('processesExistingEnrollments')]
    public ?bool $processesExistingEnrollments;

    /**
     * @var ?string $publicName Optional subscriber-facing display name shown on the unsubscribe and preferences page when `userCancellable` is enabled. `null` falls back to `name`.
     */
    #[JsonProperty('publicName')]
    public ?string $publicName;

    /**
     * @var ?SequenceRecurringEnrollment $recurringEnrollment Recurring schedule of a manual-trigger sequence, or null. Change it with PUT /sequences/{sequenceId}/recurring-enrollment.
     */
    #[JsonProperty('recurringEnrollment')]
    public ?SequenceRecurringEnrollment $recurringEnrollment;

    /**
     * @var ?string $replyProfileId
     */
    #[JsonProperty('replyProfileId')]
    public ?string $replyProfileId;

    /**
     * @var ?string $replyToEmail
     */
    #[JsonProperty('replyToEmail')]
    public ?string $replyToEmail;

    /**
     * @var ?string $replyToName
     */
    #[JsonProperty('replyToName')]
    public ?string $replyToName;

    /**
     * @var ?string $senderProfileId
     */
    #[JsonProperty('senderProfileId')]
    public ?string $senderProfileId;

    /**
     * @var ?SequenceSendingWindow $sendingWindow
     */
    #[JsonProperty('sendingWindow')]
    public ?SequenceSendingWindow $sendingWindow;

    /**
     * @var ?bool $sendToNotSubscribed Whether marketing emails in this sequence also go to contacts whose status is `not_subscribed`. This is the value in effect, after the trigger default is applied.
     */
    #[JsonProperty('sendToNotSubscribed')]
    public ?bool $sendToNotSubscribed;

    /**
     * @var ?string $sequenceUnsubscribeRedirectUrl Optional static HTTPS URL without credentials, up to 2048 characters. Redirects only after confirmed sequence-only cancellation. Defaults to null. Omit on update to preserve or pass null or blank to clear. Set sequenceUnsubscribePlacement on footer blocks to inline (default) or above.
     */
    #[JsonProperty('sequenceUnsubscribeRedirectUrl')]
    public ?string $sequenceUnsubscribeRedirectUrl;

    /**
     * @var ?bool $showSequenceUnsubscribeLink Whether footers of emails sent by this sequence include a separate "Unsubscribe from this sequence" link alongside the default unsubscribe link.
     */
    #[JsonProperty('showSequenceUnsubscribeLink')]
    public ?bool $showSequenceUnsubscribeLink;

    /**
     * @var ?value-of<SequenceStatus> $status
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @var ?string $trigger
     */
    #[JsonProperty('trigger')]
    public ?string $trigger;

    /**
     * @var ?array<string, mixed> $triggerConfig
     */
    #[JsonProperty('triggerConfig'), ArrayType(['string' => 'mixed'])]
    public ?array $triggerConfig;

    /**
     * @var ?DateTime $updatedAt
     */
    #[JsonProperty('updatedAt'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $updatedAt;

    /**
     * @var ?bool $userCancellable
     */
    #[JsonProperty('userCancellable')]
    public ?bool $userCancellable;

    /**
     * @param array{
     *   acceptsNewEnrollments?: ?bool,
     *   activeSubscribersOnly?: ?bool,
     *   audienceAutoEnroll?: ?SequenceAudienceAutoEnroll,
     *   bccEmails?: ?array<string>,
     *   createdAt?: ?DateTime,
     *   description?: ?string,
     *   effectiveStatus?: ?value-of<SequenceEffectiveStatus>,
     *   effectiveStatusSummary?: ?string,
     *   enrollmentPaused?: ?bool,
     *   frequencyCapEnabled?: ?bool,
     *   fromEmail?: ?string,
     *   fromName?: ?string,
     *   id?: ?string,
     *   key?: ?string,
     *   keyDates?: ?SequenceKeyDates,
     *   labelIds?: ?array<string>,
     *   labels?: ?array<string>,
     *   managedBy?: ?value-of<SequenceSummaryManagedBy>,
     *   name?: ?string,
     *   pausedAt?: ?DateTime,
     *   pausedByUser?: ?SequenceSummaryPausedByUser,
     *   pausedByUserId?: ?string,
     *   pauseReason?: ?string,
     *   pauseSource?: ?string,
     *   processesExistingEnrollments?: ?bool,
     *   publicName?: ?string,
     *   recurringEnrollment?: ?SequenceRecurringEnrollment,
     *   replyProfileId?: ?string,
     *   replyToEmail?: ?string,
     *   replyToName?: ?string,
     *   senderProfileId?: ?string,
     *   sendingWindow?: ?SequenceSendingWindow,
     *   sendToNotSubscribed?: ?bool,
     *   sequenceUnsubscribeRedirectUrl?: ?string,
     *   showSequenceUnsubscribeLink?: ?bool,
     *   status?: ?value-of<SequenceStatus>,
     *   trigger?: ?string,
     *   triggerConfig?: ?array<string, mixed>,
     *   updatedAt?: ?DateTime,
     *   userCancellable?: ?bool,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->acceptsNewEnrollments = $values['acceptsNewEnrollments'] ?? null;
        $this->activeSubscribersOnly = $values['activeSubscribersOnly'] ?? null;
        $this->audienceAutoEnroll = $values['audienceAutoEnroll'] ?? null;
        $this->bccEmails = $values['bccEmails'] ?? null;
        $this->createdAt = $values['createdAt'] ?? null;
        $this->description = $values['description'] ?? null;
        $this->effectiveStatus = $values['effectiveStatus'] ?? null;
        $this->effectiveStatusSummary = $values['effectiveStatusSummary'] ?? null;
        $this->enrollmentPaused = $values['enrollmentPaused'] ?? null;
        $this->frequencyCapEnabled = $values['frequencyCapEnabled'] ?? null;
        $this->fromEmail = $values['fromEmail'] ?? null;
        $this->fromName = $values['fromName'] ?? null;
        $this->id = $values['id'] ?? null;
        $this->key = $values['key'] ?? null;
        $this->keyDates = $values['keyDates'] ?? null;
        $this->labelIds = $values['labelIds'] ?? null;
        $this->labels = $values['labels'] ?? null;
        $this->managedBy = $values['managedBy'] ?? null;
        $this->name = $values['name'] ?? null;
        $this->pausedAt = $values['pausedAt'] ?? null;
        $this->pausedByUser = $values['pausedByUser'] ?? null;
        $this->pausedByUserId = $values['pausedByUserId'] ?? null;
        $this->pauseReason = $values['pauseReason'] ?? null;
        $this->pauseSource = $values['pauseSource'] ?? null;
        $this->processesExistingEnrollments = $values['processesExistingEnrollments'] ?? null;
        $this->publicName = $values['publicName'] ?? null;
        $this->recurringEnrollment = $values['recurringEnrollment'] ?? null;
        $this->replyProfileId = $values['replyProfileId'] ?? null;
        $this->replyToEmail = $values['replyToEmail'] ?? null;
        $this->replyToName = $values['replyToName'] ?? null;
        $this->senderProfileId = $values['senderProfileId'] ?? null;
        $this->sendingWindow = $values['sendingWindow'] ?? null;
        $this->sendToNotSubscribed = $values['sendToNotSubscribed'] ?? null;
        $this->sequenceUnsubscribeRedirectUrl = $values['sequenceUnsubscribeRedirectUrl'] ?? null;
        $this->showSequenceUnsubscribeLink = $values['showSequenceUnsubscribeLink'] ?? null;
        $this->status = $values['status'] ?? null;
        $this->trigger = $values['trigger'] ?? null;
        $this->triggerConfig = $values['triggerConfig'] ?? null;
        $this->updatedAt = $values['updatedAt'] ?? null;
        $this->userCancellable = $values['userCancellable'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
