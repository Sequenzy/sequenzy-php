<?php

namespace Sequenzy\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Core\Types\ArrayType;

class SequenceInboundWebhookFieldMapping extends JsonSerializableType
{
    /**
     * @var string $email Dot path to the subscriber email in the webhook payload. A key that itself contains dots, such as `data.user_email`, is matched as one key, so `properties.data.user_email` reads `{"properties": {"data.user_email": "..."}}`.
     */
    #[JsonProperty('email')]
    public string $email;

    /**
     * @var ?array<string> $emailFallbacks Optional fallback dot paths tried in order when the primary email path is missing or does not hold a valid address.
     */
    #[JsonProperty('emailFallbacks'), ArrayType(['string'])]
    public ?array $emailFallbacks;

    /**
     * @var ?string $eventNamePath Optional payload dot path whose scalar value derives the emitted event name (`<prefix>.<value>`). Falls back to the webhook base eventName when missing, non-scalar, or over the 50-event-per-prefix cap.
     */
    #[JsonProperty('eventNamePath')]
    public ?string $eventNamePath;

    /**
     * @var ?string $eventNamePrefix Optional prefix prepended to derived event names. Defaults to the webhook base eventName.
     */
    #[JsonProperty('eventNamePrefix')]
    public ?string $eventNamePrefix;

    /**
     * @var ?string $firstName
     */
    #[JsonProperty('firstName')]
    public ?string $firstName;

    /**
     * @var ?string $lastName
     */
    #[JsonProperty('lastName')]
    public ?string $lastName;

    /**
     * @var ?bool $passthroughPayload When true (default when omitted), sanitized payload fields up to 4 segments deep and 16 KiB are passed through as trigger data alongside any explicit `properties` aliases. Set false to forward only explicitly mapped `properties`.
     */
    #[JsonProperty('passthroughPayload')]
    public ?bool $passthroughPayload;

    /**
     * @var ?array<string, string> $properties
     */
    #[JsonProperty('properties'), ArrayType(['string' => 'string'])]
    public ?array $properties;

    /**
     * @param array{
     *   email: string,
     *   emailFallbacks?: ?array<string>,
     *   eventNamePath?: ?string,
     *   eventNamePrefix?: ?string,
     *   firstName?: ?string,
     *   lastName?: ?string,
     *   passthroughPayload?: ?bool,
     *   properties?: ?array<string, string>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->email = $values['email'];
        $this->emailFallbacks = $values['emailFallbacks'] ?? null;
        $this->eventNamePath = $values['eventNamePath'] ?? null;
        $this->eventNamePrefix = $values['eventNamePrefix'] ?? null;
        $this->firstName = $values['firstName'] ?? null;
        $this->lastName = $values['lastName'] ?? null;
        $this->passthroughPayload = $values['passthroughPayload'] ?? null;
        $this->properties = $values['properties'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
