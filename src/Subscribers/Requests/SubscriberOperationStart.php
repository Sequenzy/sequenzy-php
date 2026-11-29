<?php

namespace Sequenzy\Subscribers\Requests;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Core\Types\ArrayType;
use Sequenzy\Subscribers\Types\SubscriberOperationStartAudience;
use Sequenzy\Subscribers\Types\SubscriberOperationStartKind;

class SubscriberOperationStart extends JsonSerializableType
{
    /**
     * @var ?array<string, mixed> $attributes Required for update_attributes. Custom attributes to set (keeping JSON value types) or null to clear. Reserved names (email, firstName, lastName, internal) are rejected.
     */
    #[JsonProperty('attributes'), ArrayType(['string' => 'mixed'])]
    public ?array $attributes;

    /**
     * @var ?SubscriberOperationStartAudience $audience Defaults to all contacts. Selection walks live pages before mutations, excludes contacts created after the request, and is not a point-in-time database snapshot. Provide root or filters, never both.
     */
    #[JsonProperty('audience')]
    public ?SubscriberOperationStartAudience $audience;

    /**
     * @var value-of<SubscriberOperationStartKind> $kind
     */
    #[JsonProperty('kind')]
    public string $kind;

    /**
     * @var ?bool $onlyIfMissing update_attributes only. When true, skips keys that already have a non-empty value on each contact (preserves 0 and false; fills missing, null, and empty string). Cannot be combined with null values.
     */
    #[JsonProperty('onlyIfMissing')]
    public ?bool $onlyIfMissing;

    /**
     * @var string $requestKey Reuse after an uncertain response. Different normalized settings with the same company/key return 409.
     */
    #[JsonProperty('requestKey')]
    public string $requestKey;

    /**
     * @var ?array<string> $tags Required for add_tags. Tag names, normalized like single-contact tags.
     */
    #[JsonProperty('tags'), ArrayType(['string'])]
    public ?array $tags;

    /**
     * @var ?bool $triggerAutomations Requires automations:trigger.
     */
    #[JsonProperty('triggerAutomations')]
    public ?bool $triggerAutomations;

    /**
     * @param array{
     *   kind: value-of<SubscriberOperationStartKind>,
     *   requestKey: string,
     *   attributes?: ?array<string, mixed>,
     *   audience?: ?SubscriberOperationStartAudience,
     *   onlyIfMissing?: ?bool,
     *   tags?: ?array<string>,
     *   triggerAutomations?: ?bool,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->attributes = $values['attributes'] ?? null;
        $this->audience = $values['audience'] ?? null;
        $this->kind = $values['kind'];
        $this->onlyIfMissing = $values['onlyIfMissing'] ?? null;
        $this->requestKey = $values['requestKey'];
        $this->tags = $values['tags'] ?? null;
        $this->triggerAutomations = $values['triggerAutomations'] ?? null;
    }
}
