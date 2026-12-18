<?php

namespace Sequenzy\Types;

enum InboundWebhookSummaryOptInMode: string
{
    case Default_ = "default";
    case Confirmed = "confirmed";
    case NotSubscribed = "not_subscribed";
}
