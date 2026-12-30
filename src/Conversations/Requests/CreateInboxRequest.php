<?php

namespace Sequenzy\Conversations\Requests;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;

class CreateInboxRequest extends JsonSerializableType
{
    /**
     * @var ?string $domain One of the domains from List inboxes. Defaults to the oldest verified receiving domain, else inbound.sequenzy.com.
     */
    #[JsonProperty('domain')]
    public ?string $domain;

    /**
     * @var string $name Name before the @.
     */
    #[JsonProperty('name')]
    public string $name;

    /**
     * @param array{
     *   name: string,
     *   domain?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->domain = $values['domain'] ?? null;
        $this->name = $values['name'];
    }
}
