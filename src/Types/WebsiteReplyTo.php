<?php

namespace Sequenzy\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;

/**
 * The domain's own reply address, used when an email from this domain has no Reply-To of its own. Null when the domain uses the workspace default. Set it with PATCH /websites/{domain}.
 */
class WebsiteReplyTo extends JsonSerializableType
{
    /**
     * @var string $email
     */
    #[JsonProperty('email')]
    public string $email;

    /**
     * @var ?string $name
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var string $replyProfileId
     */
    #[JsonProperty('replyProfileId')]
    public string $replyProfileId;

    /**
     * @param array{
     *   email: string,
     *   replyProfileId: string,
     *   name?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->email = $values['email'];
        $this->name = $values['name'] ?? null;
        $this->replyProfileId = $values['replyProfileId'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
