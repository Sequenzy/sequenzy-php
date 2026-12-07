<?php

namespace Sequenzy\Types;

enum BulkSubscriberUpdateResultPreviousStatus: string
{
    case Active = "active";
    case NotSubscribed = "not_subscribed";
    case Unsubscribed = "unsubscribed";
    case Bounced = "bounced";
}
