<?php

namespace Sequenzy\Types;

enum InboundWebhookSummaryStatus: string
{
    case PendingSetup = "pending_setup";
    case Active = "active";
}
