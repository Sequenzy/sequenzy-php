<?php

namespace Sequenzy\Traits;

use Sequenzy\Types\SequenceAudienceAutoEnroll;
use DateTime;
use Sequenzy\Types\SequenceEffectiveStatus;
use Sequenzy\Types\SequenceKeyDates;
use Sequenzy\Types\SequenceSummaryManagedBy;
use Sequenzy\Types\SequenceSummaryPausedByUser;
use Sequenzy\Types\SequenceRecurringEnrollment;
use Sequenzy\Types\SequenceSendingWindow;
use Sequenzy\Types\SequenceStatus;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Core\Types\ArrayType;
use Sequenzy\Core\Types\Date;

/**
 * @property ?bool $acceptsNewEnrollments
 * @property ?bool $activeSubscribersOnly
 * @property ?SequenceAudienceAutoEnroll $audienceAutoEnroll
 * @property ?array<string> $bccEmails
 * @property ?DateTime $createdAt
 * @property ?string $description
 * @property ?value-of<SequenceEffectiveStatus> $effectiveStatus
 * @property ?string $effectiveStatusSummary
 * @property ?bool $enrollmentPaused
 * @property ?bool $frequencyCapEnabled
 * @property ?string $fromEmail
 * @property ?string $fromName
 * @property ?string $id
 * @property ?string $key
 * @property ?SequenceKeyDates $keyDates
 * @property ?array<string> $labelIds
 * @property ?array<string> $labels
 * @property ?value-of<SequenceSummaryManagedBy> $managedBy
 * @property ?string $name
 * @property ?DateTime $pausedAt
 * @property ?SequenceSummaryPausedByUser $pausedByUser
 * @property ?string $pausedByUserId
 * @property ?string $pauseReason
 * @property ?string $pauseSource
 * @property ?bool $processesExistingEnrollments
 * @property ?string $publicName
 * @property ?SequenceRecurringEnrollment $recurringEnrollment
 * @property ?string $replyProfileId
 * @property ?string $replyToEmail
 * @property ?string $replyToName
 * @property ?string $senderProfileId
 * @property ?SequenceSendingWindow $sendingWindow
 * @property ?bool $sendToNotSubscribed
 * @property ?string $sequenceUnsubscribeRedirectUrl
 * @property ?bool $showSequenceUnsubscribeLink
 * @property ?value-of<SequenceStatus> $status
 * @property ?string $trigger
 * @property ?array<string, mixed> $triggerConfig
 * @property ?DateTime $updatedAt
 * @property ?bool $userCancellable
 */
trait SequenceSummary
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
}
