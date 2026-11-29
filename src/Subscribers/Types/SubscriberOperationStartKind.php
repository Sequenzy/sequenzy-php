<?php

namespace Sequenzy\Subscribers\Types;

enum SubscriberOperationStartKind: string
{
    case AddTags = "add_tags";
    case UpdateAttributes = "update_attributes";
}
