<?php

namespace Sequenzy\Transactional\Requests;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Types\Attachment;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Core\Types\ArrayType;
use Sequenzy\Core\Types\Union;
use Sequenzy\Transactional\Types\SendTransactionalRequestEmailType;
use Sequenzy\Transactional\Types\SendTransactionalRequestTrackingSettings;

class SendTransactionalRequest extends JsonSerializableType
{
    /**
     * @var ?string $idempotencyKey Caller-owned key for one logical email. Reuse the same key and request on retries to receive the original send for 14 days. Reusing the key with different content returns 409.
     */
    public ?string $idempotencyKey;

    /**
     * File attachments for the email. Each attachment must have a filename and either:
     * - `content`: Base64-encoded file content
     * - `path`: URL to fetch the file from
     *
     * Set `contentId` to embed the file as an inline image the HTML references with `<img src="cid:VALUE">` instead of attaching it.
     *
     * Maximum 10 attachments and 15MB total per email.
     *
     * @var ?array<Attachment> $attachments
     */
    #[JsonProperty('attachments'), ArrayType([Attachment::class])]
    public ?array $attachments;

    /**
     * @var (
     *    string
     *   |array<string>
     * )|null $bcc Blind-carbon-copy recipient email address(es). Duplicates already present in `to` or `cc` are removed.
     */
    #[JsonProperty('bcc'), Union('string', ['string'], 'null')]
    public string|array|null $bcc;

    /**
     * @var ?string $body Canonical email body HTML content (required if not using a template slug).
     */
    #[JsonProperty('body')]
    public ?string $body;

    /**
     * @var (
     *    string
     *   |array<string>
     * )|null $cc Visible carbon-copy recipient email address(es). Duplicates already present in `to` are removed.
     */
    #[JsonProperty('cc'), Union('string', ['string'], 'null')]
    public string|array|null $cc;

    /**
     * @var ?bool $deliver Set to `false` to render, store, and emit events and webhooks without handing the message to SES or KumoMTA. Emails sent solely to `*@sink.sequenzy.com` are captured automatically. Free up to 500 captured sends per workspace per day (429 when exceeded).
     */
    #[JsonProperty('deliver')]
    public ?bool $deliver;

    /**
     * @var ?value-of<SendTransactionalRequestEmailType> $emailType Delivery policy. Marketing mode requires one recipient, creates or links a minimal subscriber, honors unsubscribe suppression, adds the standard footer, and emits RFC 8058 List-Unsubscribe and List-Unsubscribe-Post headers.
     */
    #[JsonProperty('emailType')]
    public ?string $emailType;

    /**
     * Custom from address. Format: "Name <email>" or just "email".
     * Use a valid address of up to 254 characters (up to 64 before `@`) and a display name of up to 255 characters.
     * If either is invalid or the domain is unverified, Sequenzy uses the template or default sender. Set `strictFrom: true` to reject with 400 instead.
     * When the address exactly matches an existing sender identity (the display name disambiguates if
     * several identities share the address), that identity - including its sending route - is used for
     * the send; otherwise the template or company-default identity is kept and this field only changes
     * the visible From.
     *  Mutually exclusive with senderProfileId, fromEmail and fromName.
     *
     * @var ?string $from
     */
    #[JsonProperty('from')]
    public ?string $from;

    /**
     * @var ?string $fromEmail Address of an existing verified sender profile in this company. Mutually exclusive with senderProfileId and from. If several identities share the address, select one with fromName.
     */
    #[JsonProperty('fromEmail')]
    public ?string $fromEmail;

    /**
     * @var ?string $fromName Display name selecting an existing identity on fromEmail. Requires fromEmail; mutually exclusive with senderProfileId and from. Does not create a profile.
     */
    #[JsonProperty('fromName')]
    public ?string $fromName;

    /**
     * @var ?array<string, string> $headers Extra email headers as header name to string value, up to 50 applied. Names use letters, digits and hyphens (max 100 characters); values are one line of printable ASCII and each `Name: value` line fits in 998 characters. A transactional send can carry your own `List-Unsubscribe`, plus `List-Unsubscribe-Post: List-Unsubscribe=One-Click` for RFC 8058 one-click unsubscribe; unsubscribes through your link are not suppressed in Sequenzy. Marketing sends always use Sequenzy's signed unsubscribe headers, so `List-Unsubscribe`, `List-Unsubscribe-Post`, `Precedence` and `Feedback-ID` are not applied. Headers Sequenzy manages (From, Sender, To, Cc, Bcc, Reply-To, Subject, Date, Message-ID, MIME-Version, Return-Path, Received, Received-SPF, Delivered-To, DKIM-Signature, Authentication-Results, and names starting with Content-, X-Sequenzy-, X-SES-, ARC- or Resent-) are never applied. A header that cannot be applied never fails the request; it is listed in the response `ignoredHeaders`. Names match case-insensitively; when names differ only in case, only the first one is considered, even if it is not applied. A retry of a failed delivery (dashboard or outage recovery) resends without these headers.
     */
    #[JsonProperty('headers'), ArrayType(['string' => 'string'])]
    public ?array $headers;

    /**
     * @var ?string $html Compatibility alias for `body`. Accepted with `subject` for direct sends and must match `body` when both are provided.
     */
    #[JsonProperty('html')]
    public ?string $html;

    /**
     * @var ?string $preview Preview text for the email (only used with direct content)
     */
    #[JsonProperty('preview')]
    public ?string $preview;

    /**
     * @var ?string $replyProfileId Existing reply profile ID. Mutually exclusive with replyTo and replyToName. Overrides the saved template and default reply identity.
     */
    #[JsonProperty('replyProfileId')]
    public ?string $replyProfileId;

    /**
     * @var (
     *    string
     *   |array<string>
     * )|null $replyTo Reply-to address, comma-separated list, or array of up to 5 addresses (255 characters total) formatted as "Name <email>", "\"Name, Inc\" <email>", or a bare email. Pair a single bare address with replyToName instead of embedding a display name. Invalid values return 400; an empty string is treated as omitted. Mutually exclusive with replyProfileId. With reply tracking enabled, Sequenzy sends a trackable Reply-To and stores these addresses as forwarding destinations. Without a reply override, saved-template sends prefer the template reply profile; otherwise sends prefer the effective sending-domain default, then company default, then the first company reply profile.
     */
    #[JsonProperty('replyTo'), Union('string', ['string'], 'null')]
    public string|array|null $replyTo;

    /**
     * @var ?string $replyToName Display name for a bare replyTo address. Requires replyTo and is mutually exclusive with replyProfileId. Does not create a profile.
     */
    #[JsonProperty('replyToName')]
    public ?string $replyToName;

    /**
     * @var ?string $senderProfileId Existing verified sender profile ID. Mutually exclusive with fromEmail, fromName and from. Selects that identity and its sending route; does not create a profile.
     */
    #[JsonProperty('senderProfileId')]
    public ?string $senderProfileId;

    /**
     * @var ?string $slug Canonical slug of the transactional email template to use (mutually exclusive with direct content).
     */
    #[JsonProperty('slug')]
    public ?string $slug;

    /**
     * @var ?bool $strictFrom When true, rejects the request with 400 if `from` is missing, invalid, or its sending domain is not verified and ready to send, instead of silently falling back to the default sender. Also prevents delivery-time fallback to a shared domain if the custom domain fails after acceptance: the email waits and retries, or fails, instead of going out under another address. A dashboard retry keeps these rules for 7 days and for requests up to 4 MB; a later or larger retry, or a separate retry of one CC or BCC copy, is sent without strictFrom. Shared Sequenzy domains return 400. With a bare `from` address, the display name is the one saved for exactly that address in your sender profiles; the email has none when no single profile matches or when a sender on another root domain has the same name, unless `from` is on your workspace's website domain (a domain added without `fromName` copies the default sender's). Pass "Name <email>" to set it on the send. Without a `replyTo` or `replyProfileId`, the Reply-To never comes from another root domain by default: it is the domain's own reply address, or a template or workspace reply address on the same root domain as `from`, otherwise the `from` address. Replies are tracked only when you have a receiving domain on that root domain. Requires `from`.
     */
    #[JsonProperty('strictFrom')]
    public ?bool $strictFrom;

    /**
     * @var ?string $subject Email subject (required if not using slug)
     */
    #[JsonProperty('subject')]
    public ?string $subject;

    /**
     * @var ?string $subscriberExternalId Customer-owned subscriber ID for single-recipient sends. If it matches an existing subscriber, analytics and localization use that subscriber; the value is also stored on the send and emitted as external_id in outbound email webhooks even when no subscriber exists. Maximum length is 255 characters.
     */
    #[JsonProperty('subscriberExternalId')]
    public ?string $subscriberExternalId;

    /**
     * @var ?string $templateId Compatibility alias for `slug`. Despite the field name, pass the saved transactional email API slug, not its database ID. Must match `slug` when both are provided.
     */
    #[JsonProperty('templateId')]
    public ?string $templateId;

    /**
     * @var (
     *    string
     *   |array<string>
     * ) $to Recipient email address(es). Can be a single email string or an array of up to 50 emails.
     */
    #[JsonProperty('to'), Union('string', ['string'])]
    public string|array $to;

    /**
     * @var ?string $trackAs Direct content only. Names the email type so its sends are counted under one code-managed transactional email, created on first use. Up to 255 ASCII letters, digits, spaces and `. _ - : /`, including at least one letter or digit; it is normalized like a slug. Cannot be combined with `slug`/`templateId`.
     */
    #[JsonProperty('trackAs')]
    public ?string $trackAs;

    /**
     * @var ?SendTransactionalRequestTrackingSettings $trackingSettings Per-send tracking opt-outs. Omitted fields follow the company Transactional API open, click, and reply tracking defaults. Set false to disable tracking for this send. Neither true nor omission can enable tracking disabled by account-wide or Transactional API settings.
     */
    #[JsonProperty('trackingSettings')]
    public ?SendTransactionalRequestTrackingSettings $trackingSettings;

    /**
     * @var ?array<string, mixed> $variables Variables for template replacement (works with both modes). Values can be scalars, nested objects, or arrays used by repeat blocks. For a single recipient, stored subscriber first and last names fill missing name variables; explicit request variables take precedence. Raw HTML templates can use simple subscriber/custom-attribute conditionals such as `{{#if subscriber.plan}}...{{else}}...{{/if}}` and `{{#unless subscriber.plan}}...{{/unless}}`. Variables are always HTML-escaped; a template can prefix a tag with `html.` (`{{html.prerenderedHtml}}`) to insert a trusted HTML value unescaped. Injected HTML is sanitized (scripts, event handlers, and dangerous URLs are stripped), only applies in HTML text position, and must not contain end-user input. Likely variable issues are returned as non-blocking diagnostics when possible; missing required variables without defaults render as empty strings and do not block sending.
     */
    #[JsonProperty('variables'), ArrayType(['string' => 'mixed'])]
    public ?array $variables;

    /**
     * @param array{
     *   to: (
     *    string
     *   |array<string>
     * ),
     *   idempotencyKey?: ?string,
     *   attachments?: ?array<Attachment>,
     *   bcc?: (
     *    string
     *   |array<string>
     * )|null,
     *   body?: ?string,
     *   cc?: (
     *    string
     *   |array<string>
     * )|null,
     *   deliver?: ?bool,
     *   emailType?: ?value-of<SendTransactionalRequestEmailType>,
     *   from?: ?string,
     *   fromEmail?: ?string,
     *   fromName?: ?string,
     *   headers?: ?array<string, string>,
     *   html?: ?string,
     *   preview?: ?string,
     *   replyProfileId?: ?string,
     *   replyTo?: (
     *    string
     *   |array<string>
     * )|null,
     *   replyToName?: ?string,
     *   senderProfileId?: ?string,
     *   slug?: ?string,
     *   strictFrom?: ?bool,
     *   subject?: ?string,
     *   subscriberExternalId?: ?string,
     *   templateId?: ?string,
     *   trackAs?: ?string,
     *   trackingSettings?: ?SendTransactionalRequestTrackingSettings,
     *   variables?: ?array<string, mixed>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->idempotencyKey = $values['idempotencyKey'] ?? null;
        $this->attachments = $values['attachments'] ?? null;
        $this->bcc = $values['bcc'] ?? null;
        $this->body = $values['body'] ?? null;
        $this->cc = $values['cc'] ?? null;
        $this->deliver = $values['deliver'] ?? null;
        $this->emailType = $values['emailType'] ?? null;
        $this->from = $values['from'] ?? null;
        $this->fromEmail = $values['fromEmail'] ?? null;
        $this->fromName = $values['fromName'] ?? null;
        $this->headers = $values['headers'] ?? null;
        $this->html = $values['html'] ?? null;
        $this->preview = $values['preview'] ?? null;
        $this->replyProfileId = $values['replyProfileId'] ?? null;
        $this->replyTo = $values['replyTo'] ?? null;
        $this->replyToName = $values['replyToName'] ?? null;
        $this->senderProfileId = $values['senderProfileId'] ?? null;
        $this->slug = $values['slug'] ?? null;
        $this->strictFrom = $values['strictFrom'] ?? null;
        $this->subject = $values['subject'] ?? null;
        $this->subscriberExternalId = $values['subscriberExternalId'] ?? null;
        $this->templateId = $values['templateId'] ?? null;
        $this->to = $values['to'];
        $this->trackAs = $values['trackAs'] ?? null;
        $this->trackingSettings = $values['trackingSettings'] ?? null;
        $this->variables = $values['variables'] ?? null;
    }
}
