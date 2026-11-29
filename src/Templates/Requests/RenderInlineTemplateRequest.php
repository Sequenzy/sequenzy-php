<?php

namespace Sequenzy\Templates\Requests;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Core\Types\ArrayType;
use Sequenzy\Templates\Types\RenderInlineTemplateRequestEmailDirection;
use Sequenzy\Templates\Types\RenderInlineTemplateRequestSubscriber;

class RenderInlineTemplateRequest extends JsonSerializableType
{
    /**
     * @var ?array<array<string, mixed>> $blocks Sequenzy email block JSON array to render. Mutually exclusive with html.
     */
    #[JsonProperty('blocks'), ArrayType([['string' => 'mixed']])]
    public ?array $blocks;

    /**
     * @var ?value-of<RenderInlineTemplateRequestEmailDirection> $emailDirection Optional text direction (ltr or rtl). Omit or pass null to use the company's email direction.
     */
    #[JsonProperty('emailDirection')]
    public ?string $emailDirection;

    /**
     * @var ?array<string, mixed> $emailTheme Optional full or partial emailTheme override. Omit or pass null to use the company's email theme.
     */
    #[JsonProperty('emailTheme'), ArrayType(['string' => 'mixed'])]
    public ?array $emailTheme;

    /**
     * @var ?string $fontFamily Optional font family override. Omit or pass null to use the company's font family.
     */
    #[JsonProperty('fontFamily')]
    public ?string $fontFamily;

    /**
     * @var ?string $html Raw HTML email content to render. Mutually exclusive with blocks.
     */
    #[JsonProperty('html')]
    public ?string $html;

    /**
     * @var ?bool $isTransactional When true, omits the unsubscribe footer and treats variables as transactional sender variables, matching transactional email sends.
     */
    #[JsonProperty('isTransactional')]
    public ?bool $isTransactional;

    /**
     * @var ?string $locale Locale code used for date/number formatting and company footer localization. Defaults to the company's language or en.
     */
    #[JsonProperty('locale')]
    public ?string $locale;

    /**
     * @var ?string $previewText Optional inbox preview text.
     */
    #[JsonProperty('previewText')]
    public ?string $previewText;

    /**
     * @var ?string $subject Optional subject line. Merge tags are resolved and returned in subject.
     */
    #[JsonProperty('subject')]
    public ?string $subject;

    /**
     * @var ?RenderInlineTemplateRequestSubscriber $subscriber Personalize as an ad-hoc contact. Mutually exclusive with subscriberId.
     */
    #[JsonProperty('subscriber')]
    public ?RenderInlineTemplateRequestSubscriber $subscriber;

    /**
     * @var ?string $subscriberId Personalize as this stored subscriber. Mutually exclusive with subscriber. The rendered HTML then carries that subscriber's details, so this field additionally requires the subscribers:read scope.
     */
    #[JsonProperty('subscriberId')]
    public ?string $subscriberId;

    /**
     * @var ?bool $tracking Apply the company's auto-UTM link decoration as a real send would. Per-send click redirects and the open pixel need a real email send record and are never present in a render.
     */
    #[JsonProperty('tracking')]
    public ?bool $tracking;

    /**
     * @var ?array<string, mixed> $variables Extra merge variables layered over the contact's attributes.
     */
    #[JsonProperty('variables'), ArrayType(['string' => 'mixed'])]
    public ?array $variables;

    /**
     * @param array{
     *   blocks?: ?array<array<string, mixed>>,
     *   emailDirection?: ?value-of<RenderInlineTemplateRequestEmailDirection>,
     *   emailTheme?: ?array<string, mixed>,
     *   fontFamily?: ?string,
     *   html?: ?string,
     *   isTransactional?: ?bool,
     *   locale?: ?string,
     *   previewText?: ?string,
     *   subject?: ?string,
     *   subscriber?: ?RenderInlineTemplateRequestSubscriber,
     *   subscriberId?: ?string,
     *   tracking?: ?bool,
     *   variables?: ?array<string, mixed>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->blocks = $values['blocks'] ?? null;
        $this->emailDirection = $values['emailDirection'] ?? null;
        $this->emailTheme = $values['emailTheme'] ?? null;
        $this->fontFamily = $values['fontFamily'] ?? null;
        $this->html = $values['html'] ?? null;
        $this->isTransactional = $values['isTransactional'] ?? null;
        $this->locale = $values['locale'] ?? null;
        $this->previewText = $values['previewText'] ?? null;
        $this->subject = $values['subject'] ?? null;
        $this->subscriber = $values['subscriber'] ?? null;
        $this->subscriberId = $values['subscriberId'] ?? null;
        $this->tracking = $values['tracking'] ?? null;
        $this->variables = $values['variables'] ?? null;
    }
}
