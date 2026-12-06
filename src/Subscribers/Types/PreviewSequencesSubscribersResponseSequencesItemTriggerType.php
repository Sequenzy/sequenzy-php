<?php

namespace Sequenzy\Subscribers\Types;

enum PreviewSequencesSubscribersResponseSequencesItemTriggerType: string
{
    case ContactAdded = "contact_added";
    case TagAdded = "tag_added";
    case ContactSubscribed = "contact_subscribed";
}
