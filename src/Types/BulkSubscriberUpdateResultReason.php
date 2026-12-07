<?php

namespace Sequenzy\Types;

enum BulkSubscriberUpdateResultReason: string
{
    case StatusMismatch = "status_mismatch";
}
