<?php

namespace Sequenzy\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;

class SalesforceSettingsOptInFieldsItem extends JsonSerializableType
{
    /**
     * @var string $label Display name in Salesforce.
     */
    #[JsonProperty('label')]
    public string $label;

    /**
     * @var string $name Field API name.
     */
    #[JsonProperty('name')]
    public string $name;

    /**
     * @var value-of<SalesforceSettingsOptInFieldsItemObject> $object
     */
    #[JsonProperty('object')]
    public string $object;

    /**
     * @param array{
     *   label: string,
     *   name: string,
     *   object: value-of<SalesforceSettingsOptInFieldsItemObject>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->label = $values['label'];
        $this->name = $values['name'];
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
