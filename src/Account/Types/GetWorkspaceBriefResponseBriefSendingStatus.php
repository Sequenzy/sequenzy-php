<?php

namespace Sequenzy\Account\Types;

enum GetWorkspaceBriefResponseBriefSendingStatus: string
{
    case Active = "active";
    case Paused = "paused";
    case Suspended = "suspended";
}
