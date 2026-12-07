<?php

namespace Sequenzy\Subscribers\Types;

enum BulkSubscriberUpdateRequestCustomAttributesStrategy: string
{
    case Merge = "merge";
    case Replace = "replace";
}
