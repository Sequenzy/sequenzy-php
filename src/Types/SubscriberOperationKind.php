<?php

namespace Sequenzy\Types;

enum SubscriberOperationKind: string
{
    case AddTags = "add_tags";
    case UpdateAttributes = "update_attributes";
}
