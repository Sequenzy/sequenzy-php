<?php

namespace Sequenzy\Types;

enum SequenceStepInputType: string
{
    case Email = "email";
    case Sms = "sms";
    case Push = "push";
    case SendNotification = "send_notification";
    case Notify = "notify";
    case CreateDiscount = "create_discount";
    case Discount = "discount";
    case UpdateSubscriber = "update_subscriber";
}
