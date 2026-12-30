<?php

namespace Sequenzy\Types;

enum WorkspaceSsoChangeActionAction: string
{
    case Enforce = "enforce";
    case Disable = "disable";
    case Remove = "remove";
    case Promote = "promote";
    case CancelRotation = "cancelRotation";
}
