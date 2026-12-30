<?php

namespace Sequenzy\Integrations\Requests;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Types\SalesforceConfig;
use Sequenzy\Core\Json\JsonProperty;

class UpdateSalesforceSettingsRequest extends JsonSerializableType
{
    /**
     * @var SalesforceConfig $config
     */
    #[JsonProperty('config')]
    public SalesforceConfig $config;

    /**
     * @var string $revision Latest revision from getSalesforceSettings. Read again before retrying an uncertain write.
     */
    #[JsonProperty('revision')]
    public string $revision;

    /**
     * @param array{
     *   config: SalesforceConfig,
     *   revision: string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->config = $values['config'];
        $this->revision = $values['revision'];
    }
}
