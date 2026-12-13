<?php

namespace Sequenzy\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;

class EmailAiStyleCanvasThemeLayout extends JsonSerializableType
{
    /**
     * @var ?value-of<EmailAiStyleCanvasThemeLayoutBlockSpacingMode> $blockSpacingMode Preserve this value when copying a theme. Manual keeps your chosen gap in pixels. Auto spaces new body paragraphs one line apart.
     */
    #[JsonProperty('blockSpacingMode')]
    public ?string $blockSpacingMode;

    /**
     * @var ?value-of<EmailAiStyleCanvasThemeLayoutContentAlign> $contentAlign
     */
    #[JsonProperty('contentAlign')]
    public ?string $contentAlign;

    /**
     * @var ?value-of<EmailAiStyleCanvasThemeLayoutContentWidthMode> $contentWidthMode
     */
    #[JsonProperty('contentWidthMode')]
    public ?string $contentWidthMode;

    /**
     * @param array{
     *   blockSpacingMode?: ?value-of<EmailAiStyleCanvasThemeLayoutBlockSpacingMode>,
     *   contentAlign?: ?value-of<EmailAiStyleCanvasThemeLayoutContentAlign>,
     *   contentWidthMode?: ?value-of<EmailAiStyleCanvasThemeLayoutContentWidthMode>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->blockSpacingMode = $values['blockSpacingMode'] ?? null;
        $this->contentAlign = $values['contentAlign'] ?? null;
        $this->contentWidthMode = $values['contentWidthMode'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
