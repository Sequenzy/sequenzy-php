<?php

namespace Sequenzy\Webhooks\Types;

enum CreateInboundWebhooksRequestOptInMode: string
{
    case Default_ = "default";
    case Confirmed = "confirmed";
}
