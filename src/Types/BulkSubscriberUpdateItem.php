<?php

namespace Sequenzy\Types;

use Sequenzy\Core\Json\JsonSerializableType;
use Sequenzy\Core\Json\JsonProperty;
use Sequenzy\Core\Types\ArrayType;

/**
 * Provide exactly one identifier (email, externalId, or subscriberId) plus the fields to update on that existing subscriber. Identifiers select the contact and never rename it.
 */
class BulkSubscriberUpdateItem extends JsonSerializableType
{
    /**
     * @var ?array<string, mixed> $customAttributes Custom attributes to apply using customAttributesStrategy (defaults to merge on bulk updates).
     */
    #[JsonProperty('customAttributes'), ArrayType(['string' => 'mixed'])]
    public ?array $customAttributes;

    /**
     * @var ?value-of<BulkSubscriberUpdateItemCustomAttributesStrategy> $customAttributesStrategy Overrides the batch-level customAttributesStrategy for this item.
     */
    #[JsonProperty('customAttributesStrategy')]
    public ?string $customAttributesStrategy;

    /**
     * @var ?string $email Existing subscriber email address (case-insensitive, trimmed).
     */
    #[JsonProperty('email')]
    public ?string $email;

    /**
     * @var ?string $externalId Existing customer-owned external ID.
     */
    #[JsonProperty('externalId')]
    public ?string $externalId;

    /**
     * @var ?string $firstName Maximum 255 Unicode characters. Excess trailing ASCII spaces are accepted as by PostgreSQL. Longer names fail that item without aborting the batch. Omit to keep unchanged, or send an empty string to clear; null is not accepted.
     */
    #[JsonProperty('firstName')]
    public ?string $firstName;

    /**
     * @var ?string $lastName Maximum 255 Unicode characters. Excess trailing ASCII spaces are accepted as by PostgreSQL. Longer names fail that item without aborting the batch. Omit to keep unchanged, or send an empty string to clear; null is not accepted.
     */
    #[JsonProperty('lastName')]
    public ?string $lastName;

    /**
     * @var ?array<value-of<BulkSubscriberUpdateItemOnlyIfStatusItem>> $onlyIfStatus Overrides the batch-level onlyIfStatus guard for this item. When the contact's current status is not in this list, the item is skipped with outcome skipped and reason status_mismatch.
     */
    #[JsonProperty('onlyIfStatus'), ArrayType(['string'])]
    public ?array $onlyIfStatus;

    /**
     * @var ?string $phone Phone number in E.164 or national format. Stored normalized to E.164. null or "" clears the phone except on phone-only contacts.
     */
    #[JsonProperty('phone')]
    public ?string $phone;

    /**
     * @var ?string $phoneCountry ISO 3166-1 alpha-2 parsing hint for national-format phone numbers, defaulting to US.
     */
    #[JsonProperty('phoneCountry')]
    public ?string $phoneCountry;

    /**
     * @var ?bool $smsConsent SMS marketing consent. true sets smsStatus to subscribed, false sets unsubscribed, omitted leaves SMS status unchanged.
     */
    #[JsonProperty('smsConsent')]
    public ?bool $smsConsent;

    /**
     * @var ?value-of<BulkSubscriberUpdateItemStatus> $status Target email status. Setting active on a not_subscribed contact activates it and rejoins its live list audiences. Setting unsubscribed or complained runs the full unsubscribe/suppression workflow. A contact who is unsubscribed or bounced cannot be set to not_subscribed.
     */
    #[JsonProperty('status')]
    public ?string $status;

    /**
     * @var ?string $subscriberId Existing Sequenzy subscriber ID.
     */
    #[JsonProperty('subscriberId')]
    public ?string $subscriberId;

    /**
     * @var ?array<string> $tags Replaces the contact's tag list when provided.
     */
    #[JsonProperty('tags'), ArrayType(['string'])]
    public ?array $tags;

    /**
     * @var ?string $timezone IANA timezone identifier such as America/New_York. Omit to keep unchanged, or send null to clear.
     */
    #[JsonProperty('timezone')]
    public ?string $timezone;

    /**
     * @param array{
     *   customAttributes?: ?array<string, mixed>,
     *   customAttributesStrategy?: ?value-of<BulkSubscriberUpdateItemCustomAttributesStrategy>,
     *   email?: ?string,
     *   externalId?: ?string,
     *   firstName?: ?string,
     *   lastName?: ?string,
     *   onlyIfStatus?: ?array<value-of<BulkSubscriberUpdateItemOnlyIfStatusItem>>,
     *   phone?: ?string,
     *   phoneCountry?: ?string,
     *   smsConsent?: ?bool,
     *   status?: ?value-of<BulkSubscriberUpdateItemStatus>,
     *   subscriberId?: ?string,
     *   tags?: ?array<string>,
     *   timezone?: ?string,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->customAttributes = $values['customAttributes'] ?? null;
        $this->customAttributesStrategy = $values['customAttributesStrategy'] ?? null;
        $this->email = $values['email'] ?? null;
        $this->externalId = $values['externalId'] ?? null;
        $this->firstName = $values['firstName'] ?? null;
        $this->lastName = $values['lastName'] ?? null;
        $this->onlyIfStatus = $values['onlyIfStatus'] ?? null;
        $this->phone = $values['phone'] ?? null;
        $this->phoneCountry = $values['phoneCountry'] ?? null;
        $this->smsConsent = $values['smsConsent'] ?? null;
        $this->status = $values['status'] ?? null;
        $this->subscriberId = $values['subscriberId'] ?? null;
        $this->tags = $values['tags'] ?? null;
        $this->timezone = $values['timezone'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
