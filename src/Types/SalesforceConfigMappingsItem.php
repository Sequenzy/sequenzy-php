<?php

namespace Sequenzy\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;

class SalesforceConfigMappingsItem extends JsonSerializableType
{
    /**
     * @var string $attribute Pull into sf_custom_* attributes. Push from non-sf_ attributes.
     */
    #[JsonProperty('attribute')]
    public string $attribute;

    /**
     * @var value-of<SalesforceConfigMappingsItemDirection> $direction
     */
    #[JsonProperty('direction')]
    public string $direction;

    /**
     * @var string $field Salesforce API name. Push only to Sequenzy_*__c fields.
     */
    #[JsonProperty('field')]
    public string $field;

    /**
     * @var value-of<SalesforceConfigMappingsItemObject> $object
     */
    #[JsonProperty('object')]
    public string $object;

    /**
     * @param array{
     *   attribute: string,
     *   direction: value-of<SalesforceConfigMappingsItemDirection>,
     *   field: string,
     *   object: value-of<SalesforceConfigMappingsItemObject>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->attribute = $values['attribute'];
        $this->direction = $values['direction'];
        $this->field = $values['field'];
        $this->object = $values['object'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
