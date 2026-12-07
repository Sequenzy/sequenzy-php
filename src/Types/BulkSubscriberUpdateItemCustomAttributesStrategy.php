<?php

namespace Sequenzy\Types;

enum BulkSubscriberUpdateItemCustomAttributesStrategy: string
{
    case Merge = "merge";
    case Replace = "replace";
}
