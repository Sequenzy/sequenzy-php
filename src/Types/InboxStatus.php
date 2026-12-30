<?php

namespace Sequenzy\Types;

enum InboxStatus: string
{
    case Active = "active";
    case Pending = "pending";
}
