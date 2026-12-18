<?php

namespace Sequenzy\Types;

enum SequenceBranchPathStepInputType: string
{
    case Email = "email";
    case Sms = "sms";
    case Push = "push";
    case SendNotification = "send_notification";
    case Notify = "notify";
    case Delay = "delay";
    case CreateDiscount = "create_discount";
    case Discount = "discount";
    case UpdateSubscriber = "update_subscriber";
    case Condition = "condition";
    case WaitUntil = "wait_until";
    case Webhook = "webhook";
    case Ai = "ai";
}
