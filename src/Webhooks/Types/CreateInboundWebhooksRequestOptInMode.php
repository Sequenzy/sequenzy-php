<?php

namespace Sequenzy\Webhooks\Types;

enum CreateInboundWebhooksRequestOptInMode: string
{
    case Default_ = "default";
    case Confirmed = "confirmed";
    case NotSubscribed = "not_subscribed";
}
