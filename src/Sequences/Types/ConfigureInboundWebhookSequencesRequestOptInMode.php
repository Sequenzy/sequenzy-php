<?php

namespace Sequenzy\Sequences\Types;

enum ConfigureInboundWebhookSequencesRequestOptInMode: string
{
    case Default_ = "default";
    case Confirmed = "confirmed";
    case NotSubscribed = "not_subscribed";
}
