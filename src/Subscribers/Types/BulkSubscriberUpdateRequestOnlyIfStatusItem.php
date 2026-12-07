<?php

namespace Sequenzy\Subscribers\Types;

enum BulkSubscriberUpdateRequestOnlyIfStatusItem: string
{
    case Active = "active";
    case NotSubscribed = "not_subscribed";
    case Unsubscribed = "unsubscribed";
    case Bounced = "bounced";
}
