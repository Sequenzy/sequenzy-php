<?php

namespace Sequenzy\Types;

enum SequenceAdditionalTriggersItemInactiveDaysInactivityBaseline: string
{
    case SequenceCreatedAt = "sequence_created_at";
    case SubscriberCreatedAt = "subscriber_created_at";
}
