<?php

namespace Sequenzy\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;

/**
 * The company's public newsletter archive, served at https://sequenzy.com/lp/archive/{companyId}.
 */
class PublicArchive extends JsonSerializableType
{
    /**
     * @var bool $enabled Whether the archive is on. When false, every archive page and feed returns 404.
     */
    #[JsonProperty('enabled')]
    public bool $enabled;

    /**
     * @var string $rssUrl RSS feed of the 30 newest issues.
     */
    #[JsonProperty('rssUrl')]
    public string $rssUrl;

    /**
     * @var string $url Archive home page, listing 10 issues per page, newest first, with X-Robots-Tag noindex. It only resolves while enabled is true.
     */
    #[JsonProperty('url')]
    public string $url;

    /**
     * @param array{
     *   enabled: bool,
     *   rssUrl: string,
     *   url: string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->enabled = $values['enabled'];
        $this->rssUrl = $values['rssUrl'];
        $this->url = $values['url'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
