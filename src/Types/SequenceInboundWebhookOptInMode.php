<?php

namespace Sequenzy\Types;

enum SequenceInboundWebhookOptInMode: string
{
    case Default_ = "default";
    case Confirmed = "confirmed";
    case NotSubscribed = "not_subscribed";
}
