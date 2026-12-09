<?php

namespace Sequenzy\Webhooks\Types;

enum ListInboundDeliveriesWebhooksRequestStatus: string
{
    case Processed = "processed";
    case CapturedSample = "captured_sample";
    case SkippedPaused = "skipped_paused";
    case Failed = "failed";
}
