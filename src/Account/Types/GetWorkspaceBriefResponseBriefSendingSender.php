<?php

namespace Sequenzy\Account\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;

/**
 * Sender chosen for a new campaign when you omit the sender.
 */
class GetWorkspaceBriefResponseBriefSendingSender extends JsonSerializableType
{
    /**
     * @var ?bool $ready Whether the sender passes domain and sending policy checks.
     */
    #[JsonProperty('ready')]
    public ?bool $ready;

    /**
     * @var ?string $reason Null when ready. Otherwise missing_sender, custom_sending_domain_required, dns_not_started, dns_pending, dns_failed, activation_pending, activation_failed, or sending_unavailable.
     */
    #[JsonProperty('reason')]
    public ?string $reason;

    /**
     * @var ?bool $shared True for a Sequenzy shared domain.
     */
    #[JsonProperty('shared')]
    public ?bool $shared;

    /**
     * @param array{
     *   ready?: ?bool,
     *   reason?: ?string,
     *   shared?: ?bool,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->ready = $values['ready'] ?? null;
        $this->reason = $values['reason'] ?? null;
        $this->shared = $values['shared'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
