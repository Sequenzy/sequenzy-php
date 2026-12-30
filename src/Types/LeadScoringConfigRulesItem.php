<?php

namespace Sequenzy\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Exception;

class LeadScoringConfigRulesItem extends JsonSerializableType
{
    /**
     * @var (
     *    'engagement'
     *   |'event'
     *   |'profile'
     *   |'_unknown'
     * ) $type
     */
    public readonly string $type;

    /**
     * @var (
     *    LeadScoringConfigRulesItemEngagement
     *   |LeadScoringConfigRulesItemEvent
     *   |LeadScoringConfigRulesItemProfile
     *   |mixed
     * ) $value
     */
    public readonly mixed $value;

    /**
     * @param array{
     *   type: (
     *    'engagement'
     *   |'event'
     *   |'profile'
     *   |'_unknown'
     * ),
     *   value: (
     *    LeadScoringConfigRulesItemEngagement
     *   |LeadScoringConfigRulesItemEvent
     *   |LeadScoringConfigRulesItemProfile
     *   |mixed
     * ),
     * } $values
     */
    private function __construct(
        array $values,
    ) {
        $this->type = $values['type'];
        $this->value = $values['value'];
    }

    /**
     * @param LeadScoringConfigRulesItemEngagement $engagement
     * @return LeadScoringConfigRulesItem
     */
    public static function engagement(LeadScoringConfigRulesItemEngagement $engagement): LeadScoringConfigRulesItem
    {
        return new LeadScoringConfigRulesItem([
            'type' => 'engagement',
            'value' => $engagement,
        ]);
    }

    /**
     * @param LeadScoringConfigRulesItemEvent $event
     * @return LeadScoringConfigRulesItem
     */
    public static function event(LeadScoringConfigRulesItemEvent $event): LeadScoringConfigRulesItem
    {
        return new LeadScoringConfigRulesItem([
            'type' => 'event',
            'value' => $event,
        ]);
    }

    /**
     * @param LeadScoringConfigRulesItemProfile $profile
     * @return LeadScoringConfigRulesItem
     */
    public static function profile(LeadScoringConfigRulesItemProfile $profile): LeadScoringConfigRulesItem
    {
        return new LeadScoringConfigRulesItem([
            'type' => 'profile',
            'value' => $profile,
        ]);
    }

    /**
     * @return bool
     */
    public function isEngagement(): bool
    {
        return $this->value instanceof LeadScoringConfigRulesItemEngagement && $this->type === 'engagement';
    }

    /**
     * @return LeadScoringConfigRulesItemEngagement
     */
    public function asEngagement(): LeadScoringConfigRulesItemEngagement
    {
        if (!($this->value instanceof LeadScoringConfigRulesItemEngagement && $this->type === 'engagement')) {
            throw new Exception(
                "Expected engagement; got " . $this->type . " with value of type " . get_debug_type($this->value),
            );
        }

        return $this->value;
    }

    /**
     * @return bool
     */
    public function isEvent(): bool
    {
        return $this->value instanceof LeadScoringConfigRulesItemEvent && $this->type === 'event';
    }

    /**
     * @return LeadScoringConfigRulesItemEvent
     */
    public function asEvent(): LeadScoringConfigRulesItemEvent
    {
        if (!($this->value instanceof LeadScoringConfigRulesItemEvent && $this->type === 'event')) {
            throw new Exception(
                "Expected event; got " . $this->type . " with value of type " . get_debug_type($this->value),
            );
        }

        return $this->value;
    }

    /**
     * @return bool
     */
    public function isProfile(): bool
    {
        return $this->value instanceof LeadScoringConfigRulesItemProfile && $this->type === 'profile';
    }

    /**
     * @return LeadScoringConfigRulesItemProfile
     */
    public function asProfile(): LeadScoringConfigRulesItemProfile
    {
        if (!($this->value instanceof LeadScoringConfigRulesItemProfile && $this->type === 'profile')) {
            throw new Exception(
                "Expected profile; got " . $this->type . " with value of type " . get_debug_type($this->value),
            );
        }

        return $this->value;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }

    /**
     * @return array<mixed>
     */
    public function jsonSerialize(): array
    {
        $result = [];
        $result['type'] = $this->type;

        $base = parent::jsonSerialize();
        $result = array_merge($base, $result);

        switch ($this->type) {
            case 'engagement':
                $value = $this->asEngagement()->jsonSerialize();
                $result = array_merge($value, $result);
                break;
            case 'event':
                $value = $this->asEvent()->jsonSerialize();
                $result = array_merge($value, $result);
                break;
            case 'profile':
                $value = $this->asProfile()->jsonSerialize();
                $result = array_merge($value, $result);
                break;
            case '_unknown':
            default:
                if (is_null($this->value)) {
                    break;
                }
                if ($this->value instanceof JsonSerializableType) {
                    $value = $this->value->jsonSerialize();
                    $result = array_merge($value, $result);
                } elseif (is_array($this->value)) {
                    $result = array_merge($this->value, $result);
                }
        }

        return $result;
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function jsonDeserialize(array $data): static
    {
        $args = [];
        if (!array_key_exists('type', $data)) {
            throw new Exception(
                "JSON data is missing property 'type'",
            );
        }
        $type = $data['type'];
        if (!(is_string($type))) {
            throw new Exception(
                "Expected property 'type' in JSON data to be string, instead received " . get_debug_type($data['type']),
            );
        }

        $args['type'] = $type;
        switch ($type) {
            case 'engagement':
                $args['value'] = LeadScoringConfigRulesItemEngagement::jsonDeserialize($data);
                break;
            case 'event':
                $args['value'] = LeadScoringConfigRulesItemEvent::jsonDeserialize($data);
                break;
            case 'profile':
                $args['value'] = LeadScoringConfigRulesItemProfile::jsonDeserialize($data);
                break;
            case '_unknown':
            default:
                $args['type'] = '_unknown';
                $args['value'] = $data;
        }

        // @phpstan-ignore-next-line
        return new static($args);
    }
}
