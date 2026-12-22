<?php

namespace Sequenzy\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Core\Types\ArrayType;

class WebsiteDnsRecordsRecordsItem extends JsonSerializableType
{
    /**
     * @var ?array<string, mixed> $diagnostic Why the record is not verified yet, when known.
     */
    #[JsonProperty('diagnostic'), ArrayType(['string' => 'mixed'])]
    public ?array $diagnostic;

    /**
     * @var string $name
     */
    #[JsonProperty('name')]
    public string $name;

    /**
     * @var ?int $priority Present on MX entries.
     */
    #[JsonProperty('priority')]
    public ?int $priority;

    /**
     * @var value-of<WebsiteDnsRecordsRecordsItemPurpose> $purpose return_path is the bounce subdomain (rp by default), one CNAME or, on older domains, an MX and a TXT entry. ses_return_path is the second one (rp2 by default).
     */
    #[JsonProperty('purpose')]
    public string $purpose;

    /**
     * @var bool $required
     */
    #[JsonProperty('required')]
    public bool $required;

    /**
     * @var value-of<WebsiteDnsRecordsRecordsItemStatus> $status
     */
    #[JsonProperty('status')]
    public string $status;

    /**
     * @var value-of<WebsiteDnsRecordsRecordsItemType> $type
     */
    #[JsonProperty('type')]
    public string $type;

    /**
     * @var string $value For a verified dmarc entry, the policy you already published. Never add a second v=DMARC1 record.
     */
    #[JsonProperty('value')]
    public string $value;

    /**
     * @param array{
     *   name: string,
     *   purpose: value-of<WebsiteDnsRecordsRecordsItemPurpose>,
     *   required: bool,
     *   status: value-of<WebsiteDnsRecordsRecordsItemStatus>,
     *   type: value-of<WebsiteDnsRecordsRecordsItemType>,
     *   value: string,
     *   diagnostic?: ?array<string, mixed>,
     *   priority?: ?int,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->diagnostic = $values['diagnostic'] ?? null;
        $this->name = $values['name'];
        $this->priority = $values['priority'] ?? null;
        $this->purpose = $values['purpose'];
        $this->required = $values['required'];
        $this->status = $values['status'];
        $this->type = $values['type'];
        $this->value = $values['value'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
