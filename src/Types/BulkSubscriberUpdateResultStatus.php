<?php

namespace Sequenzy\Types;

enum BulkSubscriberUpdateResultStatus: string
{
    case Active = "active";
    case NotSubscribed = "not_subscribed";
    case Unsubscribed = "unsubscribed";
    case Bounced = "bounced";
}
