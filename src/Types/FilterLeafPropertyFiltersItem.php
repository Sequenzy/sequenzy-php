<?php

namespace Sequenzy\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Core\Types\Union;

class FilterLeafPropertyFiltersItem extends JsonSerializableType
{
    /**
     * @var value-of<FilterLeafPropertyFiltersItemOperator> $operator
     */
    #[JsonProperty('operator')]
    public string $operator;

    /**
     * @var string $path Dot-separated property path (letters, numbers, `_`, `-`, `$`, optional `[]` for arrays, up to 8 levels deep).
     */
    #[JsonProperty('path')]
    public string $path;

    /**
     * @var (
     *    string
     *   |float
     *   |bool
     *   |array<(
     *    string
     *   |float
     * )>
     * )|null $value Scalar string, number, or boolean for comparison operators, or an array of up to 50 strings/numbers for `one_of`. Omit for `exists` and `not_exists`.
     */
    #[JsonProperty('value'), Union('string', 'float', 'bool', [new Union('string', 'float')], 'null')]
    public string|float|bool|array|null $value;

    /**
     * @param array{
     *   operator: value-of<FilterLeafPropertyFiltersItemOperator>,
     *   path: string,
     *   value?: (
     *    string
     *   |float
     *   |bool
     *   |array<(
     *    string
     *   |float
     * )>
     * )|null,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->operator = $values['operator'];
        $this->path = $values['path'];
        $this->value = $values['value'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
