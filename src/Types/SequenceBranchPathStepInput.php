<?php

namespace Sequenzy\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Core\Types\ArrayType;

/**
 * Step created inside a sequence path.
 */
class SequenceBranchPathStepInput extends JsonSerializableType
{
    /**
     * @var ?array<EmailBlock> $blocks Email blocks for email steps. Put visual styling under styles; top-level style keys such as backgroundColor, backgroundOpacity, borderColor, borderWidth, and borderRadius are normalized into styles.
     */
    #[JsonProperty('blocks'), ArrayType([EmailBlock::class])]
    public ?array $blocks;

    /**
     * @var ?string $body Push steps only. Notification message; merge tags work.
     */
    #[JsonProperty('body')]
    public ?string $body;

    /**
     * @var ?SequencePathStepConfig $config
     */
    #[JsonProperty('config')]
    public ?SequencePathStepConfig $config;

    /**
     * @var ?SequenceDelayInput $delay
     */
    #[JsonProperty('delay')]
    public ?SequenceDelayInput $delay;

    /**
     * @var ?float $delayMs Delay in milliseconds. Useful for standalone delay steps.
     */
    #[JsonProperty('delayMs')]
    public ?float $delayMs;

    /**
     * @var ?array<string, mixed> $discount Discount configuration for create_discount steps.
     */
    #[JsonProperty('discount'), ArrayType(['string' => 'mixed'])]
    public ?array $discount;

    /**
     * @var ?string $fromEmail Email steps only. From address for the new step; its domain must be verified. Mutually exclusive with senderProfileId.
     */
    #[JsonProperty('fromEmail')]
    public ?string $fromEmail;

    /**
     * @var ?string $fromName Email steps only. Display name override for the new step. With fromEmail, also names a newly created sender profile.
     */
    #[JsonProperty('fromName')]
    public ?string $fromName;

    /**
     * @var ?string $html HTML content for email steps.
     */
    #[JsonProperty('html')]
    public ?string $html;

    /**
     * @var ?string $iconUrl Push steps only. Optional https web push icon.
     */
    #[JsonProperty('iconUrl')]
    public ?string $iconUrl;

    /**
     * @var ?string $imageUrl Push steps only. Optional https image.
     */
    #[JsonProperty('imageUrl')]
    public ?string $imageUrl;

    /**
     * @var ?array<string> $imageUrls SMS steps only. Up to 2 publicly reachable image URLs sent as MMS media.
     */
    #[JsonProperty('imageUrls'), ArrayType(['string'])]
    public ?array $imageUrls;

    /**
     * @var ?value-of<SequenceBranchPathStepInputIneligibleAction> $ineligibleAction SMS and push steps. skip (default) continues the sequence when the contact can't receive the message (SMS - no phone, no consent, unsupported country; push - no active device); exit removes them from the sequence.
     */
    #[JsonProperty('ineligibleAction')]
    public ?string $ineligibleAction;

    /**
     * @var ?string $label SMS steps only. Display label for the step in the builder.
     */
    #[JsonProperty('label')]
    public ?string $label;

    /**
     * @var ?array<PushLocalization> $localizations Push steps only. Versions in the workspace's other languages; see PushLocalization. Use POST /push/translate to write them with AI. To edit an existing step's versions, send the whole list in nodeUpdates changes.localizations.
     */
    #[JsonProperty('localizations'), ArrayType([PushLocalization::class])]
    public ?array $localizations;

    /**
     * @var ?string $name Email template name for email steps.
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var ?value-of<SequenceBranchPathStepInputNodeType> $nodeType Advanced node type for non-email sequence path actions.
     */
    #[JsonProperty('nodeType')]
    public ?string $nodeType;

    /**
     * @var ?bool $notifyAdmins Notification steps only. Notify workspace owner and admins (defaults to true).
     */
    #[JsonProperty('notifyAdmins')]
    public ?bool $notifyAdmins;

    /**
     * @var ?array<value-of<SequenceBranchPathStepInputPlatformsItem>> $platforms Push steps only. Limit delivery to these platforms; omit for all.
     */
    #[JsonProperty('platforms'), ArrayType(['string'])]
    public ?array $platforms;

    /**
     * @var ?string $previewText Email preview text.
     */
    #[JsonProperty('previewText')]
    public ?string $previewText;

    /**
     * @var ?array<string> $recipients Notification steps only. Up to 10 explicit workspace member or same-domain teammate email addresses.
     */
    #[JsonProperty('recipients'), ArrayType(['string'])]
    public ?array $recipients;

    /**
     * @var ?string $replyProfileId Email steps only. Reply profile for the new step. Omit to inherit from the preceding email step. Mutually exclusive with replyTo.
     */
    #[JsonProperty('replyProfileId')]
    public ?string $replyProfileId;

    /**
     * @var ?string $replyTo Email steps only. Reply-To address for the new step. Mutually exclusive with replyProfileId.
     */
    #[JsonProperty('replyTo')]
    public ?string $replyTo;

    /**
     * @var ?string $replyToName Email steps only. Reply-To display name override for this step. Requires replyTo; omit it when using replyProfileId, which already carries its own display name.
     */
    #[JsonProperty('replyToName')]
    public ?string $replyToName;

    /**
     * @var ?string $senderProfileId Email steps only. Sender profile for the new step. Omit to inherit the sender identity of the email step it is inserted after. Mutually exclusive with fromEmail.
     */
    #[JsonProperty('senderProfileId')]
    public ?string $senderProfileId;

    /**
     * @var ?string $subject Email or notification subject. Required for email and send_notification steps.
     */
    #[JsonProperty('subject')]
    public ?string $subject;

    /**
     * @var ?string $text SMS steps only. Plain-text message body; merge tags like {{FIRST_NAME}} work.
     */
    #[JsonProperty('text')]
    public ?string $text;

    /**
     * @var ?string $title Push steps only. Notification title; merge tags work.
     */
    #[JsonProperty('title')]
    public ?string $title;

    /**
     * @var ?value-of<SequenceBranchPathStepInputType> $type Step type. Omit for email steps, use sms for a native SMS step, push for a push notification step, send_notification to email workspace admins or same-domain teammates, delay for a standalone wait, or wait_until to hold contacts until they match conditions.
     */
    #[JsonProperty('type')]
    public ?string $type;

    /**
     * @var ?string $url Push steps only. Link opened on tap - an https URL or an app deep link.
     */
    #[JsonProperty('url')]
    public ?string $url;

    /**
     * @var ?SequenceWaitUntilInput $waitUntil
     */
    #[JsonProperty('waitUntil')]
    public ?SequenceWaitUntilInput $waitUntil;

    /**
     * @var ?SequenceWaitUntilKeyDateInput $waitUntilKeyDate
     */
    #[JsonProperty('waitUntilKeyDate')]
    public ?SequenceWaitUntilKeyDateInput $waitUntilKeyDate;

    /**
     * @var ?SequenceWaitUntilWeekdayInput $waitUntilWeekday
     */
    #[JsonProperty('waitUntilWeekday')]
    public ?SequenceWaitUntilWeekdayInput $waitUntilWeekday;

    /**
     * @param array{
     *   blocks?: ?array<EmailBlock>,
     *   body?: ?string,
     *   config?: ?SequencePathStepConfig,
     *   delay?: ?SequenceDelayInput,
     *   delayMs?: ?float,
     *   discount?: ?array<string, mixed>,
     *   fromEmail?: ?string,
     *   fromName?: ?string,
     *   html?: ?string,
     *   iconUrl?: ?string,
     *   imageUrl?: ?string,
     *   imageUrls?: ?array<string>,
     *   ineligibleAction?: ?value-of<SequenceBranchPathStepInputIneligibleAction>,
     *   label?: ?string,
     *   localizations?: ?array<PushLocalization>,
     *   name?: ?string,
     *   nodeType?: ?value-of<SequenceBranchPathStepInputNodeType>,
     *   notifyAdmins?: ?bool,
     *   platforms?: ?array<value-of<SequenceBranchPathStepInputPlatformsItem>>,
     *   previewText?: ?string,
     *   recipients?: ?array<string>,
     *   replyProfileId?: ?string,
     *   replyTo?: ?string,
     *   replyToName?: ?string,
     *   senderProfileId?: ?string,
     *   subject?: ?string,
     *   text?: ?string,
     *   title?: ?string,
     *   type?: ?value-of<SequenceBranchPathStepInputType>,
     *   url?: ?string,
     *   waitUntil?: ?SequenceWaitUntilInput,
     *   waitUntilKeyDate?: ?SequenceWaitUntilKeyDateInput,
     *   waitUntilWeekday?: ?SequenceWaitUntilWeekdayInput,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->blocks = $values['blocks'] ?? null;
        $this->body = $values['body'] ?? null;
        $this->config = $values['config'] ?? null;
        $this->delay = $values['delay'] ?? null;
        $this->delayMs = $values['delayMs'] ?? null;
        $this->discount = $values['discount'] ?? null;
        $this->fromEmail = $values['fromEmail'] ?? null;
        $this->fromName = $values['fromName'] ?? null;
        $this->html = $values['html'] ?? null;
        $this->iconUrl = $values['iconUrl'] ?? null;
        $this->imageUrl = $values['imageUrl'] ?? null;
        $this->imageUrls = $values['imageUrls'] ?? null;
        $this->ineligibleAction = $values['ineligibleAction'] ?? null;
        $this->label = $values['label'] ?? null;
        $this->localizations = $values['localizations'] ?? null;
        $this->name = $values['name'] ?? null;
        $this->nodeType = $values['nodeType'] ?? null;
        $this->notifyAdmins = $values['notifyAdmins'] ?? null;
        $this->platforms = $values['platforms'] ?? null;
        $this->previewText = $values['previewText'] ?? null;
        $this->recipients = $values['recipients'] ?? null;
        $this->replyProfileId = $values['replyProfileId'] ?? null;
        $this->replyTo = $values['replyTo'] ?? null;
        $this->replyToName = $values['replyToName'] ?? null;
        $this->senderProfileId = $values['senderProfileId'] ?? null;
        $this->subject = $values['subject'] ?? null;
        $this->text = $values['text'] ?? null;
        $this->title = $values['title'] ?? null;
        $this->type = $values['type'] ?? null;
        $this->url = $values['url'] ?? null;
        $this->waitUntil = $values['waitUntil'] ?? null;
        $this->waitUntilKeyDate = $values['waitUntilKeyDate'] ?? null;
        $this->waitUntilWeekday = $values['waitUntilWeekday'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
