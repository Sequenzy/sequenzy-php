<?php

namespace Sequenzy\Types;

enum BulkSubscriberUpdateItemStatus: string
{
    case Active = "active";
    case NotSubscribed = "not_subscribed";
    case Unsubscribed = "unsubscribed";
    case Bounced = "bounced";
    case Complained = "complained";
}
