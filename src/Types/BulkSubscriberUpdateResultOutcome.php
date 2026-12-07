<?php

namespace Sequenzy\Types;

enum BulkSubscriberUpdateResultOutcome: string
{
    case Updated = "updated";
    case Unchanged = "unchanged";
    case Skipped = "skipped";
    case NotFound = "not_found";
    case Failed = "failed";
}
